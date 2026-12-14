<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * Folhas operacionais do Multitel_SIMCG.xlsx (02 a 12), agora como registos no SIGI.
 *
 * Cada folha tem colunas de entrada e colunas calculadas. As calculadas são
 * sempre recalculadas no servidor (o utilizador não as pode editar), com a
 * mesma lógica das fórmulas do Excel.
 *
 * Tipos: data, texto, textolongo, numero, lista, calc.
 *   - 'unidade' só serve para mostrar (Kz, %, h…).
 *   - Percentagens guardam-se em pontos (99,5 e não 0,995).
 */
class RelatorioFolhas
{
    public static function todas(): array
    {
        return [
            'dom-noc' => [
                'ordem' => 2, 'titulo' => 'Rede · Ocorrências e disponibilidade', 'curto' => 'DOM NOC', 'area' => 'DOM',
                'colunas' => [
                    ['data', 'Data', 'data'],
                    ['pop', 'POP', 'texto'],
                    ['tecnologia', 'Tecnologia', 'texto'],
                    ['servico', 'Serviço', 'texto'],
                    ['ticket', 'Ticket', 'texto'],
                    ['min_observados', 'Minutos observados', 'numero'],
                    ['min_indisponiveis', 'Minutos indisponíveis', 'numero'],
                    ['disponibilidade', 'Disponibilidade', 'calc', '%'],
                    ['clientes_afectados', 'Clientes afectados', 'numero'],
                    ['tmra_h', 'TMRA', 'numero', 'h'],
                    ['sla', 'SLA', 'texto'],
                    ['estado', 'Estado', 'lista', null, ['Aberto', 'Em curso', 'Resolvido', 'Validado']],
                    ['causa_accao', 'Causa / acção', 'textolongo'],
                    ['responsavel', 'Responsável', 'texto'],
                ],
            ],
            'dmn' => [
                'ordem' => 3, 'titulo' => 'Comercial · Contratos, activação e facturação', 'curto' => 'DMN', 'area' => 'DMN',
                'colunas' => [
                    ['data', 'Data', 'data'],
                    ['id_contrato', 'ID contrato', 'texto'],
                    ['cliente', 'Cliente', 'texto'],
                    ['servico', 'Serviço', 'texto'],
                    ['estado', 'Estado', 'lista', null, ['Proposta', 'Contratado', 'Activo', 'Cancelado']],
                    ['mrr', 'MRR', 'numero', 'Kz'],
                    ['instalacao', 'Instalação', 'numero', 'Kz'],
                    ['data_activacao', 'Data activação', 'data'],
                    ['factura', 'Factura', 'texto'],
                    ['sla', 'SLA', 'texto'],
                    ['reclamacao', 'Reclamação / ticket', 'texto'],
                    ['responsavel', 'Responsável', 'texto'],
                    ['nota', 'Nota', 'textolongo'],
                ],
            ],
            'daf' => [
                'ordem' => 4, 'titulo' => 'Tesouraria · Fecho por conta e dia', 'curto' => 'DAF', 'area' => 'DAF',
                'colunas' => [
                    ['data', 'Data', 'data'],
                    ['conta', 'Conta / moeda', 'texto'],
                    ['saldo_inicial', 'Saldo inicial', 'numero'],
                    ['recebimentos', 'Recebimentos', 'numero'],
                    ['pagamentos', 'Pagamentos', 'numero'],
                    ['saldo_calculado', 'Saldo calculado', 'calc'],
                    ['saldo_extracto', 'Saldo extracto', 'numero'],
                    ['diferenca', 'Diferença', 'calc'],
                    ['facturacao', 'Facturação', 'numero', 'Kz'],
                    ['compromissos', 'Compromissos', 'numero'],
                    ['por_contabilizar', 'Por contabilizar', 'numero'],
                    ['validacao', 'Validação', 'lista', null, ['Por validar', 'Validado', 'Divergente']],
                    ['responsavel', 'Responsável', 'texto'],
                ],
            ],
            'meritos' => [
                'ordem' => 5, 'titulo' => 'Méritos · Pagamentos e dependências', 'curto' => 'Méritos', 'area' => 'DAF', 'chave_data' => 'data_entrada',
                'colunas' => [
                    ['referencia', 'Referência', 'texto'],
                    ['data_entrada', 'Data entrada', 'data'],
                    ['area', 'Área', 'texto'],
                    ['objecto', 'Objecto', 'texto'],
                    ['valor', 'Valor', 'numero'],
                    ['moeda', 'Moeda', 'lista', null, ['Kz', 'USD', 'EUR']],
                    ['estado', 'Estado', 'lista', null, ['Por confirmar', 'Submetido', 'Aprovado', 'Programado', 'Pago', 'Concluído', 'Rejeitado']],
                    ['criticidade', 'Criticidade', 'lista', null, ['Alta', 'Média', 'Baixa']],
                    ['dependencia', 'Dependência', 'texto'],
                    ['prazo', 'Prazo', 'data'],
                    ['responsavel', 'Responsável', 'texto'],
                    ['comprovativo', 'Comprovativo', 'texto'],
                    ['dias_atraso', 'Dias atraso', 'calc', 'dias'],
                ],
            ],
            'dch' => [
                'ordem' => 6, 'titulo' => 'Capital humano', 'curto' => 'DCH', 'area' => 'DCH',
                'colunas' => [
                    ['data', 'Data', 'data'],
                    ['efectivo', 'Efectivo', 'numero'],
                    ['presencas', 'Presenças', 'numero'],
                    ['ausencias', 'Ausências', 'numero'],
                    ['atrasos', 'Atrasos', 'numero'],
                    ['horas_formacao', 'Horas formação', 'numero', 'h'],
                    ['acidentes', 'Acidentes', 'numero'],
                    ['exames', 'Exames', 'numero'],
                    ['retencao', 'Retenção', 'numero', '%'],
                    ['rotatividade', 'Rotatividade', 'numero', '%'],
                    ['responsavel', 'Responsável', 'texto'],
                    ['nota', 'Nota', 'textolongo'],
                ],
            ],
            'dsq' => [
                'ordem' => 7, 'titulo' => 'Qualidade e riscos', 'curto' => 'DSQ', 'area' => 'DSQ',
                'colunas' => [
                    ['data', 'Data', 'data'],
                    ['id', 'ID', 'texto'],
                    ['processo', 'Processo', 'texto'],
                    ['nao_conformidade', 'Não conformidade / risco', 'textolongo'],
                    ['gut', 'GUT', 'numero'],
                    ['accao_correctiva', 'Acção correctiva', 'textolongo'],
                    ['prazo', 'Prazo', 'data'],
                    ['estado', 'Estado', 'texto'],
                    ['responsavel', 'Responsável', 'texto'],
                    ['evidencia', 'Evidência', 'texto'],
                    ['poupanca', 'Poupança', 'numero', 'Kz'],
                ],
            ],
            'logistica' => [
                'ordem' => 8, 'titulo' => 'Logística · Stocks e equipamentos', 'curto' => 'Logística', 'area' => 'LOG',
                'colunas' => [
                    ['data', 'Data', 'data'],
                    ['id_material', 'ID material', 'texto'],
                    ['descricao', 'Descrição', 'texto'],
                    ['pop', 'POP', 'texto'],
                    ['stock_inicial', 'Stock inicial', 'numero'],
                    ['entradas', 'Entradas', 'numero'],
                    ['saidas', 'Saídas', 'numero'],
                    ['stock_final', 'Stock final', 'calc'],
                    ['minimo', 'Mínimo', 'numero'],
                    ['alerta', 'Alerta', 'calc'],
                    ['ticket_merito', 'Ticket / mérito', 'texto'],
                    ['responsavel', 'Responsável', 'texto'],
                ],
            ],
            'projectos' => [
                'ordem' => 9, 'titulo' => 'Projectos · Execução física e financeira', 'curto' => 'Projectos', 'area' => 'PRJ',
                'colunas' => [
                    ['data', 'Data', 'data'],
                    ['projecto', 'Projecto', 'texto'],
                    ['marco', 'Marco', 'texto'],
                    ['prazo_original', 'Prazo original', 'data'],
                    ['prazo_revisto', 'Prazo revisto', 'data'],
                    ['exec_prevista', 'Execução prevista', 'numero', '%'],
                    ['exec_real', 'Execução real', 'numero', '%'],
                    ['orcamento', 'Orçamento', 'numero', 'Kz'],
                    ['pago', 'Pago', 'numero', 'Kz'],
                    ['comprometido', 'Comprometido', 'numero', 'Kz'],
                    ['merito', 'Mérito', 'texto'],
                    ['estado', 'Estado', 'texto'],
                    ['responsavel', 'Responsável', 'texto'],
                    ['evidencia', 'Evidência', 'texto'],
                ],
            ],
            'assessores' => [
                'ordem' => 10, 'titulo' => 'Assessores · Planeamento e lucratividade', 'curto' => 'Assessores', 'area' => 'ASS',
                'colunas' => [
                    ['data', 'Data', 'data'],
                    ['assessor', 'Assessor', 'texto'],
                    ['objectivo', 'Objectivo', 'texto'],
                    ['meta_semanal', 'Meta semanal', 'numero'],
                    ['realizado', 'Realizado', 'numero'],
                    ['unidade', 'Unidade', 'texto'],
                    ['prazo', 'Prazo', 'data'],
                    ['estado', 'Estado', 'texto'],
                    ['proxima_accao', 'Próxima acção', 'textolongo'],
                    ['evidencia', 'Evidência', 'texto'],
                ],
            ],
            'decisoes-dg' => [
                'ordem' => 11, 'titulo' => 'Decisões DG · Decisões e compromissos', 'curto' => 'Decisões DG', 'area' => 'DG',
                'colunas' => [
                    ['id', 'ID', 'texto'],
                    ['data', 'Data', 'data'],
                    ['instrucao', 'Instrução / proposta', 'textolongo'],
                    ['responsavel', 'Responsável', 'texto'],
                    ['prazo_original', 'Prazo original', 'data'],
                    ['prazo_revisto', 'Prazo revisto', 'data'],
                    ['estado', 'Estado', 'lista', null, ['Por aprovar', 'Aberto', 'Em curso', 'Concluído', 'Cancelado']],
                    ['evidencia', 'Evidência', 'texto'],
                    ['dias_atraso', 'Dias atraso', 'calc', 'dias'],
                    ['nota', 'Nota', 'textolongo'],
                ],
            ],
            'reconciliacao' => [
                'ordem' => 12, 'titulo' => 'Reconciliação · Divergências e controlo transversal', 'curto' => 'Reconciliação', 'area' => 'GGA',
                'colunas' => [
                    ['data', 'Data', 'data'],
                    ['id', 'ID', 'texto'],
                    ['processo', 'Processo', 'texto'],
                    ['fonte_a', 'Fonte A', 'texto'],
                    ['valor_a', 'Valor A', 'numero'],
                    ['fonte_b', 'Fonte B', 'texto'],
                    ['valor_b', 'Valor B', 'numero'],
                    ['diferenca', 'Diferença', 'calc'],
                    ['estado', 'Estado', 'lista', null, ['Aberto', 'Em análise', 'Reconciliado']],
                    ['responsavel', 'Responsável', 'texto'],
                    ['prazo', 'Prazo', 'data'],
                    ['evidencia', 'Evidência', 'textolongo'],
                ],
            ],
        ];
    }

    /** Definição de uma folha, com as colunas normalizadas. */
    public static function folha(string $slug): ?array
    {
        $f = self::todas()[$slug] ?? null;
        if (! $f) {
            return null;
        }
        $f['slug'] = $slug;
        $f['colunas'] = array_map(fn ($c) => [
            'chave' => $c[0], 'rotulo' => $c[1], 'tipo' => $c[2],
            'unidade' => $c[3] ?? null, 'opcoes' => $c[4] ?? null,
        ], $f['colunas']);
        $f['chave_data'] = $f['chave_data'] ?? 'data';
        return $f;
    }

    /** Recalcula as colunas calculadas a partir dos valores de entrada. */
    public static function calcular(string $slug, array $v): array
    {
        $n = fn ($k) => isset($v[$k]) && $v[$k] !== '' && $v[$k] !== null ? (float) $v[$k] : null;
        $hoje = Carbon::today();
        $atraso = function ($prazo) use ($hoje) {
            if (! $prazo) {
                return null;
            }
            try {
                return max(0, Carbon::parse($prazo)->startOfDay()->diffInDays($hoje, false));
            } catch (\Throwable $e) {
                return null;
            }
        };

        switch ($slug) {
            case 'dom-noc':
                $obs = $n('min_observados');
                $ind = $n('min_indisponiveis');
                $v['disponibilidade'] = ($obs === null || $ind === null || $obs <= 0 || $ind < 0 || $ind > $obs)
                    ? null : round((1 - $ind / $obs) * 100, 4);
                break;
            case 'daf':
                $si = $n('saldo_inicial'); $r = $n('recebimentos'); $p = $n('pagamentos');
                $v['saldo_calculado'] = ($si === null || $r === null || $p === null) ? null : $si + $r - $p;
                $ext = $n('saldo_extracto');
                $v['diferenca'] = ($v['saldo_calculado'] === null || $ext === null) ? null : $ext - $v['saldo_calculado'];
                break;
            case 'meritos':
                $v['dias_atraso'] = (empty($v['referencia']) || in_array($v['estado'] ?? '', ['Concluído', 'Pago', 'Rejeitado'], true))
                    ? null : $atraso($v['prazo'] ?? null);
                break;
            case 'logistica':
                $si = $n('stock_inicial'); $e = $n('entradas'); $s = $n('saidas');
                $v['stock_final'] = ($si === null || $e === null || $s === null) ? null : $si + $e - $s;
                $min = $n('minimo');
                $v['alerta'] = ($v['stock_final'] === null || $min === null) ? null : ($v['stock_final'] < $min ? 'Repor' : 'OK');
                break;
            case 'decisoes-dg':
                // No Excel conta a partir do prazo original; aqui usa o prazo revisto quando existe.
                $prazo = ! empty($v['prazo_revisto']) ? $v['prazo_revisto'] : ($v['prazo_original'] ?? null);
                $v['dias_atraso'] = (empty($v['id']) || in_array($v['estado'] ?? '', ['Concluído', 'Cancelado', 'Por aprovar'], true))
                    ? null : $atraso($prazo);
                break;
            case 'reconciliacao':
                $a = $n('valor_a'); $b = $n('valor_b');
                $v['diferenca'] = ($a === null || $b === null) ? null : $a - $b;
                break;
        }
        return $v;
    }

    /** Valor pronto a mostrar numa célula. */
    public static function mostrar(array $col, $valor): string
    {
        if ($valor === null || $valor === '') {
            return '';
        }
        if ($col['tipo'] === 'data') {
            try {
                return Carbon::parse($valor)->format('d/m/Y');
            } catch (\Throwable $e) {
                return (string) $valor;
            }
        }
        if (in_array($col['tipo'], ['numero', 'calc'], true) && is_numeric($valor)) {
            $u = $col['unidade'] === 'dias' ? null : $col['unidade'];
            $txt = RelatorioCalculo::fmt($valor, $u ?: 'nº');
            return $col['unidade'] === 'dias' ? $txt . ' d' : $txt;
        }
        return (string) $valor;
    }

    /** Valor para pôr num campo de formulário. */
    public static function paraCampo(array $col, $valor): string
    {
        if ($valor === null) {
            return '';
        }
        if ($col['tipo'] === 'numero' && is_numeric($valor)) {
            $t = number_format((float) $valor, 4, ',', '');
            return rtrim(rtrim($t, '0'), ',');
        }
        return (string) $valor;
    }
}
