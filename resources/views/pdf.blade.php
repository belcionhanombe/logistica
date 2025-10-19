<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Pedido de Fundos à Tesouraria</title>
<style>
  @page { size: A4; margin: 16mm; }
  * { box-sizing: border-box; }
  html, body { height: 100%; }
  body {
    font-family: DejaVu Sans, Arial, Helvetica, sans-serif;
    font-size: 12px;
    margin: 0;
    -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
    position: relative;
  }

  /* 🔹 Imagem de fundo */

  .bg-image{
    position: fixed; top:0; left:0; width:100%; height:100%;
    background: url('{{ public_path("imagens/bg.png") }}') no-repeat center center;
    background-size: cover;
    opacity: .10; z-index: -1;
  }

  .wrap { padding: 8mm 6mm; position: relative; z-index: 1; }
  table { width: 100%; border-collapse: collapse; table-layout: fixed; }
  .box, .box th, .box td { border: 1px solid #000; }
  .box th, .box td { padding: 8px 10px; vertical-align: middle; }
  .topline { margin: 10mm 6mm 4mm; }
  .logo { font-weight: 700; }
  .title {
    text-align: center;
    font-weight: 700;
    font-size: 15px;
    padding: 10px 0;
  }
  .w-30 { width: 30%; }
  .w-50 { width: 50%; }
</style>
</head>
<body>

  <!-- 🔹 Fundo -->
  <div class="bg-image"></div>

  <!-- 🔹 Cabeçalho -->
  <div class="topline">
    <div class="logo">JOINING CONTINENTS LTD</div>
  </div>

  <!-- 🔹 Conteúdo principal -->
  <div class="wrap">
    <table class="box">
      <tr><td colspan="3" class="title">Pedido de Fundos à Tesouraria</td></tr>

      <tr><td colspan="3"><strong>Sector requisitante:</strong> {{ $pedido->sector_requisitante }}</td></tr>

      <tr>
        <td colspan="2"><strong>Fonte de financiamento:</strong> {{ $pedido->fonte_financiamento }}</td>
        <td class="w-30"><strong>Data:</strong>
          {{ $pedido->data_pedido ? \Carbon\Carbon::parse($pedido->data_pedido)->format('Y-m-d') : '' }}
        </td>
      </tr>

      <tr><td colspan="3"><strong>Receitas Próprias:</strong> {{ $pedido->receitas_proprias }}</td></tr>

      <tr>
        <td class="w-50"><strong>Requisita-se o Valor de:</strong>
          {{ number_format($pedido->valor_requisitado, 2, ',', '.') }} Mt
        </td>
        <td colspan="2"><strong>(Extenso):</strong> {{ $pedido->valor_extenso }}</td>
      </tr>

      <tr>
        <td colspan="3" style="height:22mm;">
          <strong>Para Pagamento da despesa/aquisição:</strong> {{ $pedido->descricao }}
        </td>
      </tr>

      <tr><td colspan="3"><strong>Cliente:</strong> {{ $pedido->cliente }}</td></tr>

      <tr>
        <td colspan="2" style="height:28mm;">
          <strong>O Requisitante:</strong> {{ $pedido->requisitante }}
        </td>
        <td><strong>Autorizado por:</strong> {{ $pedido->autorizado_por }}</td>
      </tr>

      <tr>
        <td colspan="2"><strong>Requisitado em:</strong>
          {{ $pedido->data_requisitado ? \Carbon\Carbon::parse($pedido->data_requisitado)->format('Y-m-d') : '' }}
        </td>
        <td><strong>Recebido em:</strong>
          {{ $pedido->data_recebido ? \Carbon\Carbon::parse($pedido->data_recebido)->format('Y-m-d') : '___ / ___ / ___' }}
        </td>
      </tr>
    </table>
  </div>

</body>
</html>
