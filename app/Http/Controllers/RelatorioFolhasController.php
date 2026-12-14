<?php

namespace App\Http\Controllers;

use App\Models\RelatorioArea;
use App\Models\RelatorioAuditoria;
use App\Models\RelatorioFolhaLinha;
use App\Support\RelatorioAcesso;
use App\Support\RelatorioCalculo as Calc;
use App\Support\RelatorioFolhas as Folhas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Folhas operacionais por área (02 DOM NOC … 12 Reconciliação) e Guia.
 */
class RelatorioFolhasController extends Controller
{
    private function acesso(): RelatorioAcesso
    {
        return RelatorioAcesso::para();
    }

    private function areaId(array $folha): ?int
    {
        return optional(RelatorioArea::where('codigo', $folha['area'])->first())->id;
    }

    private function podeVer(array $folha): bool
    {
        $a = $this->acesso();
        $areaId = $this->areaId($folha);
        return $a->consulta() || ($areaId && $a->responsavelDe($areaId));
    }

    private function podeEditar(array $folha): bool
    {
        $a = $this->acesso();
        $areaId = $this->areaId($folha);
        return $a->admin() || $a->aprovador() || ($areaId && $a->responsavelDe($areaId));
    }

    private function folhaOu404(string $slug): array
    {
        $f = Folhas::folha($slug);
        abort_unless($f, 404);
        abort_unless($this->podeVer($f), 403, 'Não tem acesso a esta folha.');
        return $f;
    }

    public function indice()
    {
        $a = $this->acesso();
        abort_unless($a->temAcesso(), 403);

        $contagens = RelatorioFolhaLinha::selectRaw('folha, count(*) as total, max(updated_at) as ultima')
            ->groupBy('folha')->get()->keyBy('folha');

        $folhas = collect(Folhas::todas())->keys()
            ->map(fn ($slug) => Folhas::folha($slug))
            ->filter(fn ($f) => $this->podeVer($f))
            ->map(function ($f) use ($contagens) {
                $c = $contagens->get($f['slug']);
                $f['total'] = $c->total ?? 0;
                $f['ultima'] = $c && $c->ultima ? Carbon::parse($c->ultima) : null;
                $f['pode_editar'] = $this->podeEditar($f);
                return $f;
            })
            ->sortBy('ordem')->values();

        return view('relatorio.folhas.indice', ['folhas' => $folhas]);
    }

    private function consulta(array $folha, Request $request)
    {
        return RelatorioFolhaLinha::with(['autor', 'editor'])
            ->where('folha', $folha['slug'])
            ->when($request->query('de'), fn ($q, $d) => $q->whereDate('data', '>=', $d))
            ->when($request->query('ate'), fn ($q, $d) => $q->whereDate('data', '<=', $d))
            ->when($request->query('q'), fn ($q, $t) => $q->where('valores', 'like', '%' . str_replace(['%', '_'], ['\%', '\_'], $t) . '%'))
            ->orderByDesc('data')->orderBy('id');
    }

    public function ver(Request $request, string $slug)
    {
        $folha = $this->folhaOu404($slug);
        $editar = null;
        if ($request->query('editar')) {
            $editar = RelatorioFolhaLinha::where('folha', $slug)->findOrFail($request->query('editar'));
        }

        return view('relatorio.folhas.ver', [
            'folha' => $folha,
            'linhas' => $this->consulta($folha, $request)->paginate(50)->withQueryString(),
            'podeEditar' => $this->podeEditar($folha),
            'editar' => $editar,
            'filtros' => $request->only(['de', 'ate', 'q']),
        ]);
    }

    /** Lê e valida os campos de entrada do formulário. Devolve [valores, erros]. */
    private function lerValores(array $folha, Request $request): array
    {
        $valores = [];
        $erros = [];
        foreach ($folha['colunas'] as $col) {
            if ($col['tipo'] === 'calc') {
                continue;
            }
            $bruto = $request->input('v.' . $col['chave']);
            $bruto = is_string($bruto) ? trim($bruto) : $bruto;
            if ($bruto === null || $bruto === '') {
                $valores[$col['chave']] = null;
                continue;
            }
            switch ($col['tipo']) {
                case 'numero':
                    $num = Calc::numero($bruto);
                    if ($num === null) {
                        $erros[] = "{$col['rotulo']}: \"{$bruto}\" não é um número.";
                    }
                    $valores[$col['chave']] = $num;
                    break;
                case 'data':
                    try {
                        $valores[$col['chave']] = Carbon::parse($bruto)->toDateString();
                    } catch (\Throwable $e) {
                        $erros[] = "{$col['rotulo']}: data inválida.";
                    }
                    break;
                case 'lista':
                    if (! in_array($bruto, $col['opcoes'], true)) {
                        $erros[] = "{$col['rotulo']}: escolha uma opção da lista.";
                    }
                    $valores[$col['chave']] = $bruto;
                    break;
                case 'textolongo':
                    $valores[$col['chave']] = mb_substr($bruto, 0, 2000);
                    break;
                default:
                    $valores[$col['chave']] = mb_substr($bruto, 0, 255);
            }
        }
        if (! array_filter($valores, fn ($v) => $v !== null)) {
            $erros[] = 'Preencha pelo menos um campo.';
        }
        return [Folhas::calcular($folha['slug'], $valores), $erros];
    }

    public function guardar(Request $request, string $slug)
    {
        $folha = $this->folhaOu404($slug);
        abort_unless($this->podeEditar($folha), 403, 'Só os responsáveis desta área podem alterar esta folha.');

        [$valores, $erros] = $this->lerValores($folha, $request);
        if ($erros) {
            return back()->withInput()->with('avisos', $erros);
        }

        $linha = $request->input('id')
            ? RelatorioFolhaLinha::where('folha', $slug)->findOrFail($request->input('id'))
            : new RelatorioFolhaLinha(['folha' => $slug, 'criado_por' => auth()->id()]);

        // Preenchimento simultâneo: não sobrepõe alterações feitas por outra pessoa entretanto.
        if ($linha->exists && $request->input('versao') !== (string) optional($linha->updated_at)->timestamp) {
            return back()->withInput()->with('erro', 'Esta linha foi alterada por ' . (optional($linha->editor)->name ?? 'outro utilizador') . ' enquanto editava. Reabra a linha e grave de novo.');
        }

        $antes = $linha->exists ? $linha->valores : null;
        $linha->valores = $valores;
        $linha->data = $valores[$folha['chave_data']] ?? null;
        $linha->actualizado_por = auth()->id();
        $linha->save();

        RelatorioAuditoria::registar($antes ? 'editar' : 'criar', 'folha:' . $slug, $linha->id, $linha->data, $antes, $valores);

        return redirect()->route('relatorio.folhas.ver', $slug)->with('sucesso', $antes ? 'Linha actualizada.' : 'Linha adicionada.');
    }

    public function apagar(string $slug, int $linha)
    {
        $folha = $this->folhaOu404($slug);
        abort_unless($this->podeEditar($folha), 403);
        $l = RelatorioFolhaLinha::where('folha', $slug)->findOrFail($linha);
        RelatorioAuditoria::registar('apagar', 'folha:' . $slug, $l->id, $l->data, $l->valores, null);
        $l->delete();

        return back()->with('sucesso', 'Linha apagada. Continua guardada no registo de alterações.');
    }

    public function alteracoes(string $slug, int $linha)
    {
        $folha = $this->folhaOu404($slug);
        $l = RelatorioFolhaLinha::withTrashed()->where('folha', $slug)->findOrFail($linha);

        return view('relatorio.folhas.alteracoes', [
            'folha' => $folha,
            'linha' => $l,
            'logs' => RelatorioAuditoria::with('user')->where('entidade', 'folha:' . $slug)->where('entidade_id', $l->id)->orderByDesc('id')->get(),
        ]);
    }

    public function exportar(Request $request, string $slug)
    {
        $folha = $this->folhaOu404($slug);
        $linhas = $this->consulta($folha, $request)->get();
        RelatorioAuditoria::registar('exportar', 'folha:' . $slug, null, null, null, $request->query());

        $export = new class($folha, $linhas) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings, \Maatwebsite\Excel\Concerns\ShouldAutoSize {
            private array $folha;
            private Collection $linhas;
            public function __construct(array $folha, Collection $linhas) { $this->folha = $folha; $this->linhas = $linhas; }
            public function headings(): array
            {
                return array_merge(array_map(fn ($c) => $c['rotulo'] . ($c['unidade'] && $c['unidade'] !== 'dias' ? " ({$c['unidade']})" : ''), $this->folha['colunas']), ['Registado por', 'Actualizado em']);
            }
            public function collection()
            {
                return $this->linhas->map(function ($l) {
                    $v = Folhas::calcular($this->folha['slug'], $l->valores ?? []);
                    $linha = array_map(fn ($c) => $v[$c['chave']] ?? null, $this->folha['colunas']);
                    $linha[] = optional($l->autor)->name;
                    $linha[] = optional($l->updated_at)->format('Y-m-d H:i');
                    return $linha;
                });
            }
        };

        return Excel::download($export, 'relatorio_' . $slug . '_' . now()->format('Ymd_His') . '.xlsx');
    }

    public function guia()
    {
        abort_unless($this->acesso()->temAcesso(), 403);
        return view('relatorio.guia');
    }
}
