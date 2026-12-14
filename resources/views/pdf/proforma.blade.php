<!DOCTYPE html>
<html lang="pt">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Proposta Multitel</title>
  <style>
    /* Reset de estilos */
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: Arial, sans-serif;
      background-color: #f5f5f5;
      padding: 20px;
      color: #333;
    }

    .container {
      background-color: #ffffff;
      padding: 20px;
      max-width: 900px;
      margin: 0 auto;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    /* Cabeçalho */
    .header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      margin-bottom: 15px;
    }

    .proposal-info {
      flex: 1;
      text-align: left;
    }

    .company-info {
      text-align: right;
    }

    .company-logo {
      margin-bottom: 10px;
    }

    .company-logo img {
      max-width: 120px;
      height: auto;
    }

    .proposal-info h3, .company-info h2 {
      margin-bottom: 8px;
      color: #007bff;
      font-size: 18px;
    }

    .proposal-info p, .company-info p {
      margin: 3px 0;
      font-size: 14px;
      color: #555;
    }

    /* Descrição da solução */
    .solution-description {
      margin-bottom: 15px;
      border-bottom: 2px solid #007bff;
      padding-bottom: 10px;
    }

    .solution-description h3 {
      font-size: 16px;
      color: #007bff;
      margin-bottom: 8px;
    }

    .solution-description p {
      font-size: 14px;
      line-height: 1.5;
      color: #555;
    }

    /* Tabela */
    .proposal-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 15px;
      font-size: 14px;
    }

    .proposal-table th, .proposal-table td {
      padding: 8px;
      border-bottom: 1px solid #ddd;
      text-align: left; /* Alinhar todo o texto à esquerda por padrão */
    }

    .proposal-table th {
      background-color: #007bff;
      color: white;
      font-weight: bold;
    }

    .proposal-table td {
      background-color: #fafafa;
    }

    /* Alinhar a coluna "Total" à direita */
    .proposal-table td:last-child {
      text-align: right;
    }

    .proposal-table tr:hover {
      background-color: #f1f1f1;
    }

    /* Totais e QRCode */
    .totals-section {
      display: flex;
      justify-content: flex-end;
      align-items: flex-start;
      margin-top: 20px;
    }

    .totals-content {
      text-align: right;
      margin-right: 20px; /* Espaço entre o resumo e o QRCode */
    }

    .totals-content p {
      margin: 5px 0;
      font-size: 16px;
      color: #555;
    }

    .total {
      font-size: 18px;
      font-weight: bold;
      color: #007bff;
    }

    .qrcode img {
      width: 100px; /* Tamanho do QRCode */
      height: auto;
    }

    /* Informações adicionais */
    .notes {
      background-color: #f9f9f9;
      padding: 10px;
      border-left: 4px solid #007bff;
      margin-top: 20px;
    }

    .notes h3 {
      margin-bottom: 8px;
      font-size: 16px;
      color: #007bff;
    }

    .notes p {
      font-size: 14px;
      line-height: 1.5;
      color: #555;
    }

    /* Responsividade */
    @media (max-width: 600px) {
      .header {
        flex-direction: column;
        align-items: flex-start;
      }

      .company-info {
        text-align: left;
        margin-top: 15px;
      }

      .proposal-table th, .proposal-table td {
        padding: 6px;
        font-size: 12px;
      }

      .totals-content p {
        font-size: 14px;
      }

      .total {
        font-size: 16px;
      }

      .totals-section {
        flex-direction: column;
        align-items: flex-end;
      }

      .qrcode img {
        margin-top: 10px;
      }
    }

    @media print {
      body {
        background-color: white;
      }

      .container {
        box-shadow: none;
        border: 1px solid #ddd;
      }

      /* Evitar cortes de texto */
      .proposal-table td {
        page-break-inside: avoid;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Cabeçalho -->
    <div class="header">
      <div class="proposal-info">
        <h3>Proposta Nº: {{ $dados['servico']['servico'] }}</h3>
        <p><strong>Data:</strong> {{ $dados['servico']['envio'] }}</p>
        <p><strong>Cliente:</strong> {{ $dados['servico']['nome_contacto'] }}</p>
        <p><strong>Validade:</strong> 30 dias</p>
      </div>
      <div class="company-info">
        <div class="company-logo">
          <!-- Adicione o caminho do logo aqui -->
          <!-- <img src="caminho/para/logo.png" alt="Logo Multitel" /> -->
        </div>
        <h2>MULTITEL</h2>
        <p>Rua de Luanda, 123</p>
        <p>Telefone: +244 222 000 000</p>
        <p>Email: comercial@multitel.co.ao</p>
      </div>
    </div>

    <!-- Descrição da solução -->
    <section class="solution-description">
      <h3>Descrição da Solução</h3>
      <p>
        A Multitel propõe a seguinte solução tecnológica, adaptada às necessidades do cliente, 
        {{ $dados['servico']['descricao'] }}.
      </p>
    </section>

    <!-- Tabela de Materiais e Equipamentos -->
    <table class="proposal-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Tipo</th>
          <th>Descrição</th>
          <th>P. Unitário (USD)</th>
          <th>Unidade</th>
          <th>Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($dados['equipamentos'] as $equipamento)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>Equip.</td>
          <td>
            <strong>{{ $equipamento->nome }}</strong>
            <p>{{ $equipamento->descricao }}</p>
          </td>
          <td>{{ number_format($equipamento->preco, 2, ',', '.') }}</td>
          <td>{{ $equipamento->unidade }}</td>
          <td>{{ number_format($equipamento->margem_lucro, 2, ',', '.') }}</td>
        </tr>
        @endforeach

        @foreach ($dados['plataformas'] as $plataforma)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>Plataformas</td>
          <td>
            <strong>{{ $plataforma->plataforma }}</strong>
            <p>{{ $plataforma->descricao }}</p>
          </td>
          <td>{{ number_format($plataforma->preco, 2, ',', '.') }}/Mês</td>
          <td>{{ $plataforma->fidelizacao }}</td>
          <td>{{ number_format($plataforma->total, 2, ',', '.') }}</td>
        </tr>
        @endforeach

        @foreach ($dados['implementacaos'] as $implementacao)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>Item</td>
          <td><strong>{{ $implementacao->item }}</strong></td>
          <td>{{ number_format($implementacao->preco, 2, ',', '.') }} / {{ $implementacao->tipo_duracao }}</td>
          <td>{{ $implementacao->duracao }}</td>
          <td>{{ number_format($implementacao->total, 2, ',', '.') }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>

    <!-- Totais e QRCode -->
    <section class="totals-section">
      <div class="totals-content">
        <p><strong>Sub-total:</strong> {{ $dados['servico']['subtotal'] }} AOA</p>
        <p><strong>IVA (14%):</strong> {{ $dados['servico']['iva'] }} AOA</p>
        <p class="total"><strong>Total:</strong> {{ $dados['servico']['total'] }} AOA</p>
      </div>
      <div class="qrcode">
        <img src="caminho/para/qrcode.png" alt="QRCode de Acompanhamento" />
      </div>
    </section>

    <!-- Informações adicionais -->
    <section class="notes">
      <h3>Informações Adicionais</h3>
      <p>
        ✅ O pagamento deve ser efetuado em até 7 dias após a emissão desta proposta.<br />
        ✅ A instalação dos equipamentos será concluída em até 10 dias após confirmação de pagamento.<br />
        ✅ Para mais informações, entre em contato através do email <strong>comercial@multitel.co.ao</strong> ou pelo telefone <strong>+244 222 000 000</strong>.
      </p>
    </section>
  </div>
</body>
</html>