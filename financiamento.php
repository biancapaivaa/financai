<?php 
include("conexao.php");

// Valores padrão
$tipo = "imobiliario";
$valorBem = 300000;
$entrada = 30000;
$prazo = 360;
$taxaAnual = 10.0;

$parcela = $totalPago = $jurosTotais = 0;
$labels = [];
$saldos = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'];
    $valorBem = floatval($_POST['valor']);
    $entrada = floatval($_POST['entrada']);
    $prazo = intval($_POST['prazo']);
    $taxaAnual = floatval($_POST['taxa']);

    $principal = $valorBem - $entrada;
    $i = pow(1 + $taxaAnual/100, 1/12) - 1; // taxa mensal equivalente

    if ($i > 0) {
        $parcela = ($principal * $i) / (1 - pow(1 + $i, -$prazo));
    } else {
        $parcela = $principal / max(1, $prazo);
    }

    $totalPago = $parcela * $prazo;
    $jurosTotais = $totalPago - $principal;

    // Gerar saldo devedor para o gráfico
    $saldo = $principal;
    for ($mes = 1; $mes <= $prazo; $mes++) {
        $juros = $saldo * $i;
        $amortizacao = $parcela - $juros;
        $saldo -= $amortizacao;

        $labels[] = "Mês $mes";
        $saldos[] = round(max($saldo, 0), 2);
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Simulador de Financiamento</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 text-slate-800">
  <header class="bg-white shadow p-4 flex justify-between">
    <h1 class="font-bold text-xl">Simulador de Financiamento</h1>
    <nav class="space-x-4">
      <a href="index.php" class="hover:underline">Início</a>
      <a href="financiamento.php" class="hover:underline">Financiamento</a>
    </nav>
  </header>

  <main class="max-w-4xl mx-auto p-6 space-y-6">
    <form method="POST" class="bg-white p-5 rounded shadow space-y-3">
      <h2 class="text-xl font-bold">Parâmetros</h2>
      <label><br>Tipo de Financiamento</label>
      <select name="tipo" class="w-full border p-2 rounded">
        <option <?= $tipo=="imobiliario"?"selected":"" ?>>imobiliario</option>
        <option <?= $tipo=="veicular"?"selected":"" ?>>veicular</option>
        <option <?= $tipo=="pessoal"?"selected":"" ?>>pessoal</option>
      </select>
      <label><br>Valor Total</label>
      <input name="valor" type="number" step="0.01" value="<?= $valorBem ?>" placeholder="Valor do bem" class="w-full border p-2 rounded">
      <label><br>Valor da Entrada</label>
      <input name="entrada" type="number" step="0.01" value="<?= $entrada ?>" placeholder="Entrada" class="w-full border p-2 rounded">
      <label><br>Prazo (em dias)</label>
      <input name="prazo" type="number" value="<?= $prazo ?>" placeholder="Prazo (meses)" class="w-full border p-2 rounded">
      <label><br>Taxa de Juros (%)</label>
      <input name="taxa" type="number" step="0.01" value="<?= $taxaAnual ?>" placeholder="Taxa a.a. (%)" class="w-full border p-2 rounded">
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Calcular</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <div class="bg-white p-5 rounded shadow space-y-4">
      <h2 class="text-xl font-bold">Resultados da Simulação</h2>
      <p><strong>Valor da Parcela:</strong> R$ <?= number_format($parcela,2,",",".") ?></p>
      <p><strong>Custo Total do Crédito:</strong> R$ <?= number_format($totalPago,2,",",".") ?></p>
      <p><strong>Total de Juros Pagos:</strong> R$ <?= number_format($jurosTotais,2,",",".") ?></p>

      <canvas id="graficoSaldo" class="w-full h-64"></canvas>
    </div>

    <script>
      const ctx = document.getElementById('graficoSaldo').getContext('2d');
      new Chart(ctx, {
        type: 'line',
        data: {
          labels: <?= json_encode($labels) ?>,
          datasets: [{
            label: 'Saldo Devedor',
            data: <?= json_encode($saldos) ?>,
            borderColor: 'rgba(59, 130, 246, 0.8)',
            backgroundColor: 'rgba(59, 130, 246, 0.2)',
            tension: 0.2,
            fill: true,
            pointRadius: 3,
            pointBackgroundColor: 'rgba(59, 130, 246, 1)'
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: { display: true },
          },
          scales: {
            y: {
              beginAtZero: false,
              title: { display: true, text: 'Saldo (R$)' }
            },
            x: {
              title: { display: true, text: 'Meses' }
            }
          }
        }
      });
    </script>
    <?php endif; ?>
  </main>
</body>
</html>
