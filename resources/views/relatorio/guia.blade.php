@extends('relatorio.layout')
@section('titulo', 'Guia')

@php
    // Folha "01 Guia" do Multitel_SIMCG.xlsx, com a correspondência no SIGI.
    $passos = [
        [1, 'DG', 'Aprovar metas, titulares e horários.', 'Configuração: metas dos indicadores e responsáveis por área.'],
        [2, 'Áreas', 'Registar dados nas folhas operacionais; usar referência comum.', 'Folhas por área.'],
        [3, 'Áreas', 'Introduzir uma linha por KPI e data no Histórico, com meta, fonte e validação. Não repetir KPI/data.', 'Registo diário. O sistema não deixa repetir KPI e data.'],
        [4, 'GGA / DSQ', 'Reconciliar fontes e registar divergências; validar fecho.', 'Folha Reconciliação e Aprovações GGA (validar e fechar o dia).'],
        [5, 'Assessoria', 'Seleccionar data no Dashboard e intervalo na Sintonia; analisar desvios.', 'Dashboard: escolher a data e "Comparar com".'],
        [6, 'DG', 'Decidir e acompanhar compromissos até evidência de conclusão.', 'Folha Decisões DG.'],
        [7, 'Todos', 'Zero significa actividade nula; vazio significa ausência de dados. Não alterar histórico; documentar correcções.', 'Igual no sistema. Todas as correcções ficam no registo de alterações.'],
        [8, 'CTO', 'Integração futura OTRS, WispControl, contabilidade e biometria.', 'Por fazer.'],
        [9, 'Fonte', 'Parecer CEO v9 de 30/11/2026; PDF Fecho Diário Integrado, Qualidade e Disponibilidade. Valores iniciais reportados, não reconciliados.', 'Os valores importados do ficheiro entram como "Por validar".'],
        [10, 'Limite', '500 linhas por mapa; ampliar fórmulas e intervalos quando necessário. Indicadores do Histórico são inseridos manualmente; não somar rácios nem saldos.', 'No sistema não há limite de linhas nem fórmulas para ampliar.'],
    ];
@endphp

@section('conteudo')
<div class="mb-3">
    <h1 class="r-title">Como utilizar · Fecho diário</h1>
    <p class="r-sub">Procedimento do modelo SIMCG e onde se faz cada passo no SIGI.</p>
</div>
<div class="r-card">
    <div class="table-responsive">
        <table class="r-table">
            <thead><tr><th>Passo</th><th>Responsável</th><th>Procedimento</th><th>No SIGI</th></tr></thead>
            <tbody>
            @foreach($passos as [$n, $resp, $proc, $sigi])
                <tr>
                    <td class="fw-bold">{{ $n }}</td>
                    <td class="text-nowrap">{{ $resp }}</td>
                    <td>{{ $proc }}</td>
                    <td class="r-help">{{ $sigi }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
