<?php

namespace App\Http\Controllers;

use App\Exports\RelatorioHistoricoExport;
use App\Models\RelatorioArea;
use App\Models\RelatorioAuditoria;
use App\Models\RelatorioFecho;
use App\Models\RelatorioIndicador;
use App\Models\RelatorioMembro;
use App\Models\RelatorioRegisto;
use App\Models\User;
use App\Support\RelatorioAcesso;
use App\Support\RelatorioCalculo as Calc;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Módulo Relatório: registo diário por área, validação GGA, fecho diário,
 * dashboard da Direcção, histórico e configuração.
 */
class RelatorioController extends Controller
{
    private function acesso(): RelatorioAcesso
    {
        return RelatorioAcesso::para();
    }

    private function diaFechado(string $data): ?RelatorioFecho
    {
        return RelatorioFecho::whereDate('data', $data)->first();
    }

    /** Página inicial do módulo: leva cada perfil para onde trabalha. */
    public function inicio()
    {
        $a = $this->acesso();
        if ($a->preenche() && ! $a->admin()) {
            return redirect()->route('relatorio.registo');
        }
        if ($a->aprovador() && ! $a->admin()) {
            return redirect()->route('relatorio.aprovacoes');
        }
        if ($a->consulta()) {
            return redirect()->route('relatorio.dashboard');
        }
        abort(403, 'Não tem acesso ao módulo Relatório.');
    }

    /* ===================== REGISTO DIÁRIO (responsável) ===================== */

    public function registo(Request $request)
    {
        $a = $this->acesso();
        abort_unless($a->preenche(), 403, 'Não é responsável por nenhuma área.');

        $data = Calc::dataValida($request->query('data'));
        $areas = RelatorioArea::where('activo', true)
            ->when(! $a->admin(), fn ($q) => $q->whereIn('id', $a->areasResponsavel()))
            ->with(['indicadores' => fn ($q) => $q->where('activo', true)])
            ->orderBy('ordem')
            ->get();

        $areaSel = $request->query('area');
        if ($areaSel && $areas->contains('id', (int) $areaSel)) {
            $areas = $areas->where('id', (int) $areaSel)->values();
        } elseif ($a->admin() && ! $areaSel) {
            $areas = $areas->take(1); // o administrador escolhe a área no filtro
        }

        $indicadorIds = $areas->flatMap->indicadores->pluck('id');
        $registos = RelatorioRegisto::whereDate('data', $data)
            ->whereIn('indicador_id', $indicadorIds)
            ->get()
            ->keyBy('indicador_id');

        return view('relatorio.registo', [
            'data' => $data,
            'areas' => $areas,
            'todasAreas' => RelatorioArea::where('activo', true)
                ->when(! $a->admin(), fn ($q) => $q->whereIn('id', $a->areasResponsavel()))
                ->orderBy('ordem')->get(),
            'areaSel' => $areaSel,
            'registos' => $registos,
            'fecho' => $this->diaFechado($data),
        ]);
    }

    public function guardar(Request $request)
    {
        $a = $this->acesso();
        abort_unless($a->preenche(), 403);

        $request->validate([
            'data' => 'required|date|before_or_equal:today',
            'acao' => 'required|in:guardar,submeter',
            'linhas' => 'required|array',
            'linhas.*.realizado' => 'nullable|string|max:40',
            'linhas.*.fonte' => 'nullable|string|max:150',
            'linhas.*.nota' => 'nullable|string|max:2000',
            'linhas.*.versao' => 'nullable|string',
            'evidencia.*' => 'nullable|file|max:10240|mimes:pdf,jpg,jpeg,png,xlsx,xls,docx,doc,csv',
        ], [
            'data.before_or_equal' => 'Não é possível reportar datas futuras.',
            'evidencia.*.max' => 'Cada evidência pode ter no máximo 10 MB.',
            'evidencia.*.mimes' => 'Evidência: só PDF, imagens, Excel, Word ou CSV.',
        ]);

        $data = Calc::dataValida($request->input('data'));
        if ($this->diaFechado($data)) {
            return back()->with('erro', 'O dia ' . Carbon::parse($data)->format('d/m/Y') . ' já foi fechado pelo GGA. Não é possível alterar.');
        }

        $submeter = $request->input('acao') === 'submeter';
        $avisos = [];
        $gravados = 0;

        foreach ($request->input('linhas', []) as $indicadorId => $linha) {
            $ind = RelatorioIndicador::find((int) $indicadorId);
            if (! $ind || ! $ind->activo || ! $a->responsavelDe($ind->area_id)) {
                continue; // ignora indicadores de outras áreas (protecção contra ids alterados)
            }

            $textoRealizado = $linha['realizado'] ?? null;
            $realizado = Calc::numero($textoRealizado);
            if ($textoRealizado !== null && trim($textoRealizado) !== '' && $realizado === null) {
                $avisos[] = "{$ind->codigo}: valor \"{$textoRealizado}\" não é um número.";
                continue;
            }

            $ficheiro = $request->file("evidencia.$indicadorId");
            $temConteudo = $realizado !== null || ! empty($linha['fonte']) || ! empty($linha['nota']) || $ficheiro;

            DB::transaction(function () use ($ind, $data, $linha, $realizado, $ficheiro, $submeter, $temConteudo, &$avisos, &$gravados) {
                $reg = RelatorioRegisto::where('indicador_id', $ind->id)->whereDate('data', $data)->lockForUpdate()->first();

                if (! $reg && ! $temConteudo) {
                    return; // linha vazia, nada a fazer
                }

                // Preenchimento simultâneo: se outra pessoa gravou entretanto, não sobrepõe.
                $versao = $linha['versao'] ?? '';
                if ($reg && $versao !== '' && $versao !== (string) optional($reg->updated_at)->timestamp) {
                    $quem = optional($reg->responsavel)->name ?? 'outro utilizador';
                    $avisos[] = "{$ind->codigo}: foi alterado por {$quem} enquanto editava. Reveja o valor actual e grave de novo.";
                    return;
                }

                if ($reg && $reg->estado === 'validado') {
                    $avisos[] = "{$ind->codigo}: já validado pelo GGA, não foi alterado.";
                    return;
                }

                $antes = $reg ? $reg->paraAuditoria() : null;
                $reg = $reg ?: new RelatorioRegisto(['indicador_id' => $ind->id, 'data' => $data]);

                $reg->meta = $ind->meta;
                $reg->realizado = $realizado;
                $reg->fonte = $linha['fonte'] ?? null;
                $reg->nota = $linha['nota'] ?? null;
                $reg->responsavel_id = auth()->id();

                if ($ficheiro) {
                    $reg->evidencia = $ficheiro->store('relatorio/evidencias/' . substr($data, 0, 7)); // storage/app (privado)
                    $reg->evidencia_nome = mb_substr($ficheiro->getClientOriginalName(), 0, 250);
                }

                if ($submeter && $realizado !== null) {
                    $reg->estado = 'submetido';
                    $reg->submetido_em = now();
                } elseif (! $reg->exists) {
                    $reg->estado = 'rascunho';
                }

                $reg->save();
                $gravados++;

                RelatorioAuditoria::registar($antes ? ($submeter ? 'submeter' : 'editar') : 'criar', 'registo', $reg->id, $data, $antes, $reg->paraAuditoria());
            });
        }

        $msg = $gravados
            ? ($submeter ? "{$gravados} indicador(es) submetido(s) para validação do GGA." : "{$gravados} indicador(es) guardado(s) como rascunho.")
            : 'Nada foi alterado.';

        return redirect()->route('relatorio.registo', ['data' => $data, 'area' => $request->input('area')])
            ->with($gravados ? 'sucesso' : 'info', $msg)
            ->with('avisos', $avisos);
    }

    public function evidencia(RelatorioRegisto $registo)
    {
        $a = $this->acesso();
        $ind = $registo->indicador;
        abort_unless($a->consulta() || $a->responsavelDe($ind->area_id), 403);
        abort_unless($registo->evidencia && Storage::exists($registo->evidencia), 404);

        return Storage::download($registo->evidencia, $registo->evidencia_nome ?: basename($registo->evidencia));
    }

    /* ===================== APROVAÇÕES (GGA) ===================== */

    public function aprovacoes(Request $request)
    {
        abort_unless($this->acesso()->aprovador(), 403, 'Só os responsáveis do GGA podem validar.');

        $data = Calc::dataValida($request->query('data'));
        $linhas = Calc::linhas($data);
        $registos = RelatorioRegisto::with(['indicador.area', 'responsavel', 'validador'])
            ->whereDate('data', $data)
            ->where('estado', '!=', 'rascunho')
            ->get()
            ->sortBy(fn ($r) => sprintf('%05d-%05d', optional($r->indicador->area)->ordem, $r->indicador->ordem));

        $pendentesDias = RelatorioRegisto::where('estado', 'submetido')
            ->selectRaw('data, count(*) as total')
            ->groupBy('data')->orderByDesc('data')->limit(10)->get();

        return view('relatorio.aprovacoes', [
            'data' => $data,
            'registos' => $registos,
            'resumo' => Calc::resumo($linhas),
            'emFalta' => $linhas->where('estado', 'Sem dados'),
            'fecho' => $this->diaFechado($data),
            'pendentesDias' => $pendentesDias,
        ]);
    }

    public function decidir(Request $request, RelatorioRegisto $registo)
    {
        abort_unless($this->acesso()->aprovador(), 403);
        $request->validate([
            'acao' => 'required|in:validar,devolver',
            'comentario' => 'nullable|string|max:500|required_if:acao,devolver',
        ], ['comentario.required_if' => 'Indique o motivo da devolução.']);

        $data = $registo->data->toDateString();
        if ($this->diaFechado($data)) {
            return back()->with('erro', 'Este dia já está fechado.');
        }

        $validar = $request->input('acao') === 'validar';
        if ($validar && $registo->estado !== 'submetido') {
            return back()->with('erro', 'Só se validam registos submetidos.');
        }
        if (! $validar && ! in_array($registo->estado, ['submetido', 'validado'], true)) {
            return back()->with('erro', 'Este registo não está submetido.');
        }

        $antes = $registo->paraAuditoria();
        $registo->estado = $validar ? 'validado' : 'devolvido';
        $registo->validado_por = auth()->id();
        $registo->validado_em = now();
        $registo->comentario_validacao = $request->input('comentario');
        $registo->save();

        RelatorioAuditoria::registar($validar ? 'validar' : 'devolver', 'registo', $registo->id, $data, $antes, $registo->paraAuditoria());

        return back()->with('sucesso', $registo->indicador->codigo . ($validar ? ' validado.' : ' devolvido ao responsável.'));
    }

    public function validarTodos(Request $request)
    {
        abort_unless($this->acesso()->aprovador(), 403);
        $data = Calc::dataValida($request->input('data'));
        if ($this->diaFechado($data)) {
            return back()->with('erro', 'Este dia já está fechado.');
        }

        $n = 0;
        RelatorioRegisto::whereDate('data', $data)->where('estado', 'submetido')->get()
            ->each(function ($r) use (&$n, $data) {
                $antes = $r->paraAuditoria();
                $r->update(['estado' => 'validado', 'validado_por' => auth()->id(), 'validado_em' => now(), 'comentario_validacao' => null]);
                RelatorioAuditoria::registar('validar', 'registo', $r->id, $data, $antes, $r->paraAuditoria());
                $n++;
            });

        return back()->with('sucesso', "{$n} registo(s) validado(s).");
    }

    public function fecharDia(Request $request)
    {
        abort_unless($this->acesso()->aprovador(), 403);
        $data = Calc::dataValida($request->input('data'));
        if ($this->diaFechado($data)) {
            return back()->with('info', 'O dia já estava fechado.');
        }

        $pendentes = RelatorioRegisto::whereDate('data', $data)->where('estado', 'submetido')->count();
        if ($pendentes && ! $request->boolean('forcar')) {
            return back()->with('erro', "Ainda há {$pendentes} registo(s) por validar. Valide ou devolva antes de fechar.");
        }

        $linhas = Calc::linhas($data);
        $fecho = RelatorioFecho::create([
            'data' => $data,
            'fechado_por' => auth()->id(),
            'fechado_em' => now(),
            'snapshot' => $linhas->map(fn ($l) => (array) $l)->all(),
        ]);
        RelatorioAuditoria::registar('fechar_dia', 'fecho', $fecho->id, $data, null, Calc::resumo($linhas));

        return back()->with('sucesso', 'Dia ' . Carbon::parse($data)->format('d/m/Y') . ' fechado. Os valores ficam congelados no histórico.');
    }

    public function reabrirDia(Request $request)
    {
        abort_unless($this->acesso()->admin(), 403, 'Só o administrador pode reabrir um dia fechado.');
        $request->validate(['motivo' => 'required|string|max:500']);
        $data = Calc::dataValida($request->input('data'));
        $fecho = $this->diaFechado($data);
        if ($fecho) {
            RelatorioAuditoria::registar('reabrir_dia', 'fecho', $fecho->id, $data, $fecho->snapshot, ['motivo' => $request->input('motivo')]);
            $fecho->delete();
        }
        return back()->with('sucesso', 'Dia reaberto. O fecho anterior ficou guardado no registo de alterações.');
    }

    /* ===================== DASHBOARD (Direcção) ===================== */

    public function dashboard(Request $request)
    {
        abort_unless($this->acesso()->consulta(), 403);

        $ultimoDia = RelatorioRegisto::where('estado', '!=', 'rascunho')->max('data');
        $data = Calc::dataValida($request->query('data', $ultimoDia ?: null));
        $soValidados = $request->boolean('validados');
        $linhas = Calc::linhasDoDia($data, $soValidados);

        // Sintonia: comparação com um fecho anterior
        $anterior = $request->query('comparar')
            ?: RelatorioRegisto::whereDate('data', '<', $data)->where('estado', '!=', 'rascunho')->max('data');
        $linhasAnt = $anterior ? Calc::linhasDoDia(Calc::dataValida($anterior), $soValidados)->keyBy('codigo') : collect();

        // Tendência dos últimos 14 dias com reporte
        $dias = RelatorioRegisto::where('estado', '!=', 'rascunho')->whereDate('data', '<=', $data)
            ->select('data')->distinct()->orderByDesc('data')->limit(14)->pluck('data')
            ->map(fn ($d) => Carbon::parse($d)->toDateString())->reverse()->values();
        $tendencia = $dias->map(function ($d) use ($soValidados) {
            $r = Calc::resumo(Calc::linhasDoDia($d, $soValidados));
            return ['data' => Carbon::parse($d)->format('d/m'), 'pct_meta' => $r['pct_meta'], 'pct_reporte' => $r['pct_reporte']];
        });

        // Controlo transversal: decisões DG, méritos e divergências (folhas operacionais)
        $folha = fn ($slug) => \App\Models\RelatorioFolhaLinha::where('folha', $slug)->get()
            ->map(fn ($l) => \App\Support\RelatorioFolhas::calcular($slug, $l->valores ?? []));
        $decisoes = $folha('decisoes-dg');
        $meritos = $folha('meritos');
        $divergencias = $folha('reconciliacao');
        $controlo = [
            'decisoes_abertas' => $decisoes->whereNotIn('estado', ['Concluído', 'Cancelado'])->count(),
            'decisoes_atraso' => $decisoes->filter(fn ($d) => ($d['dias_atraso'] ?? 0) > 0)->count(),
            'meritos_pendentes' => $meritos->whereNotIn('estado', ['Pago', 'Concluído', 'Rejeitado'])->count(),
            'meritos_criticos' => $meritos->whereNotIn('estado', ['Pago', 'Concluído', 'Rejeitado'])->where('criticidade', 'Alta')->count(),
            'divergencias_abertas' => $divergencias->where('estado', '!=', 'Reconciliado')->count(),
        ];

        return view('relatorio.dashboard', [
            'controlo' => $controlo,
            'data' => $data,
            'anterior' => $anterior ? Calc::dataValida($anterior) : null,
            'linhas' => $linhas,
            'linhasAnt' => $linhasAnt,
            'resumo' => Calc::resumo($linhas),
            'porArea' => Calc::porArea($linhas),
            'tendencia' => $tendencia,
            'soValidados' => $soValidados,
            'fecho' => $this->diaFechado($data),
        ]);
    }

    /* ===================== HISTÓRICO ===================== */

    private function consultaHistorico(Request $request)
    {
        $a = $this->acesso();
        $de = Calc::dataValida($request->query('de', now()->subDays(30)->toDateString()));
        $ate = Calc::dataValida($request->query('ate'));

        return RelatorioRegisto::with(['indicador.area', 'responsavel', 'validador'])
            ->whereBetween('data', [$de, $ate])
            ->when(! $a->consulta(), fn ($q) => $q->whereHas('indicador', fn ($i) => $i->whereIn('area_id', $a->areasResponsavel())))
            ->when($request->query('area'), fn ($q, $area) => $q->whereHas('indicador', fn ($i) => $i->where('area_id', $area)))
            ->when($request->query('indicador'), fn ($q, $ind) => $q->where('indicador_id', $ind))
            ->when($request->query('estado'), fn ($q, $e) => $q->where('estado', $e))
            ->orderByDesc('data');
    }

    public function historico(Request $request)
    {
        $a = $this->acesso();
        abort_unless($a->temAcesso(), 403);

        $areas = RelatorioArea::orderBy('ordem')
            ->when(! $a->consulta(), fn ($q) => $q->whereIn('id', $a->areasResponsavel()))->get();

        return view('relatorio.historico', [
            'registos' => $this->consultaHistorico($request)->paginate(50)->withQueryString(),
            'areas' => $areas,
            'indicadores' => RelatorioIndicador::whereIn('area_id', $areas->pluck('id'))->orderBy('ordem')->get(),
            'fechos' => RelatorioFecho::with('utilizador')->orderByDesc('data')->limit(15)->get(),
            'filtros' => [
                'de' => $request->query('de', now()->subDays(30)->toDateString()),
                'ate' => $request->query('ate', now()->toDateString()),
                'area' => $request->query('area'),
                'indicador' => $request->query('indicador'),
                'estado' => $request->query('estado'),
            ],
        ]);
    }

    public function exportar(Request $request)
    {
        abort_unless($this->acesso()->temAcesso(), 403);
        $nome = 'relatorio_historico_' . now()->format('Ymd_His') . '.xlsx';
        RelatorioAuditoria::registar('exportar', 'historico', null, null, null, $request->query());
        return Excel::download(new RelatorioHistoricoExport($this->consultaHistorico($request)->get()), $nome);
    }

    public function alteracoes(RelatorioRegisto $registo)
    {
        $a = $this->acesso();
        abort_unless($a->consulta() || $a->responsavelDe($registo->indicador->area_id), 403);

        return view('relatorio.alteracoes', [
            'registo' => $registo->load('indicador.area'),
            'logs' => RelatorioAuditoria::with('user')->where('entidade', 'registo')
                ->where('entidade_id', $registo->id)->orderByDesc('id')->get(),
        ]);
    }

    /* ===================== CONFIGURAÇÃO (administrador) ===================== */

    public function configuracao()
    {
        abort_unless($this->acesso()->admin(), 403, 'Só o administrador (supervisor) configura o módulo.');

        return view('relatorio.configuracao', [
            'areas' => RelatorioArea::with(['direccao', 'departamento', 'membros.user'])->orderBy('ordem')->get(),
            'indicadores' => RelatorioIndicador::with('area')->orderBy('ordem')->get(),
            'globais' => RelatorioMembro::with('user')->whereNull('area_id')->get(),
            'utilizadores' => User::where('estado', '!=', 'inativo')->orderBy('name')->get(['id', 'name', 'email']),
            'direccoes' => \App\Models\Direccao::orderBy('direccao')->get(),
            'departamentos' => \App\Models\Departamento::orderBy('departamento')->get(),
        ]);
    }

    public function guardarIndicador(Request $request)
    {
        abort_unless($this->acesso()->admin(), 403);
        $dados = $request->validate([
            'id' => 'nullable|exists:relatorio_indicadores,id',
            'codigo' => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::unique('relatorio_indicadores', 'codigo')->ignore($request->input('id'))],
            'area_id' => 'required|exists:relatorio_areas,id',
            'indicador' => 'required|string|max:200',
            'periodo' => 'nullable|string|max:50',
            'unidade' => 'nullable|string|max:20',
            'meta' => 'nullable|string|max:40',
            'sentido' => 'required|in:>=,<=',
            'observacao' => 'nullable|string|max:255',
            'activo' => 'nullable|boolean',
        ]);
        $dados['meta'] = Calc::numero($dados['meta'] ?? null);
        $dados['activo'] = $request->boolean('activo');

        $ind = isset($dados['id']) ? RelatorioIndicador::find($dados['id']) : new RelatorioIndicador();
        $antes = $ind->exists ? $ind->only(['codigo', 'indicador', 'meta', 'sentido', 'unidade', 'activo']) : null;
        unset($dados['id']);
        if (! $ind->exists) {
            $dados['ordem'] = (int) RelatorioIndicador::max('ordem') + 1;
        }
        $ind->fill($dados)->save();

        RelatorioAuditoria::registar($antes ? 'editar' : 'criar', 'indicador', $ind->id, null, $antes,
            $ind->only(['codigo', 'indicador', 'meta', 'sentido', 'unidade', 'activo']));

        return back()->with('sucesso', "Indicador {$ind->codigo} guardado.");
    }

    public function guardarArea(Request $request)
    {
        abort_unless($this->acesso()->admin(), 403);
        $dados = $request->validate([
            'id' => 'nullable|exists:relatorio_areas,id',
            'codigo' => ['required', 'string', 'max:30', \Illuminate\Validation\Rule::unique('relatorio_areas', 'codigo')->ignore($request->input('id'))],
            'nome' => 'required|string|max:150',
            'direccao_id' => 'nullable|exists:direccaos,id',
            'departamento_id' => 'nullable|exists:departamentos,id',
        ]);
        $area = isset($dados['id']) ? RelatorioArea::find($dados['id']) : new RelatorioArea(['ordem' => (int) RelatorioArea::max('ordem') + 1]);
        $antes = $area->exists ? $area->only(['codigo', 'nome', 'direccao_id', 'departamento_id']) : null;
        unset($dados['id']);
        $area->fill($dados)->save();
        RelatorioAuditoria::registar($antes ? 'editar' : 'criar', 'area', $area->id, null, $antes, $area->only(['codigo', 'nome', 'direccao_id', 'departamento_id']));

        return back()->with('sucesso', "Área {$area->codigo} guardada.");
    }

    public function adicionarMembro(Request $request)
    {
        abort_unless($this->acesso()->admin(), 403);
        $dados = $request->validate([
            'user_id' => 'required|exists:users,id',
            'papel' => 'required|in:responsavel,aprovador,consulta',
            'area_id' => 'nullable|required_if:papel,responsavel|exists:relatorio_areas,id',
        ], ['area_id.required_if' => 'Escolha a área do responsável.']);
        if ($dados['papel'] !== 'responsavel') {
            $dados['area_id'] = null;
        }
        $m = RelatorioMembro::firstOrCreate($dados);
        RelatorioAuditoria::registar('adicionar_membro', 'membro', $m->id, null, null, $dados);

        return back()->with('sucesso', 'Acesso atribuído.');
    }

    public function removerMembro(RelatorioMembro $membro)
    {
        abort_unless($this->acesso()->admin(), 403);
        RelatorioAuditoria::registar('remover_membro', 'membro', $membro->id, null, $membro->only(['user_id', 'area_id', 'papel']), null);
        $membro->delete();

        return back()->with('sucesso', 'Acesso removido.');
    }
}
