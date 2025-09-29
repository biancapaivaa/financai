<?php
include("conexao.php");

// Valores padrão
$tipo = "rendaFixa";
$inicial = 1000;
$aporte = 300;
$prazo = 60;
$taxaAnual = 10.0;

$total = $investido = $rendimento = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo'];
    $inicial = floatval($_POST['inicial']);
    $aporte = floatval($_POST['aporte']);
    $prazo = intval($_POST['prazo']);
    $taxaAnual = floatval($_POST['taxa']);

    $i = pow(1 + $taxaAnual/100, 1/12) - 1; // taxa mensal
    $saldo = $inicial;

    for ($k=1; $k <= $prazo; $k++) {
        $saldo = $saldo * (1+$i) + $aporte;
    }

    $total = $saldo;
    $investido = $inicial + $aporte * $prazo;
    $rendimento = $total - $investido;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Simulador de Investimentos</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-slate-800">
  <header class="bg-white shadow p-4 flex justify-between">
    <h1 class="font-bold text-xl">Simulador de Investimentos</h1>
    <nav class="space-x-4">
      <a href="index.php" class="hover:underline">Início</a>
      <a href="investimentos.php" class="hover:underline">Investimentos</a>
    </nav>
  </header>

  <main class="max-w-4xl mx-auto p-6 space-y-6">
    <form method="POST" class="bg-white p-5 rounded shadow space-y-3">
      <h2 class="text-xl font-bold">Parâmetros</h2>
      <label><br>Tipo</label>
      <select name="tipo" class="w-full border p-2 rounded">
        <option <?= $tipo=="rendaFixa"?"selected":"" ?>>rendaFixa</option>
        <option <?= $tipo=="fii"?"selected":"" ?>>fii</option>
        <option <?= $tipo=="cdb"?"selected":"" ?>>cdb</option>
        <option <?= $tipo=="lcilca"?"selected":"" ?>>lcilca</option>
        <option <?= $tipo=="acoes"?"selected":"" ?>>acoes</option>
      </select>
      <label><br>Investimento inicial</label>
      <input name="inicial" type="number" step="0.01" value="<?= $inicial ?>" placeholder="Investimento inicial" class="w-full border p-2 rounded">
      <label>Aporte mensal</label>
      <input name="aporte" type="number" step="0.01" value="<?= $aporte ?>" placeholder="Aporte mensal" class="w-full border p-2 rounded">
      <label>Prazo (meses)</label>
      <input name="prazo" type="number" value="<?= $prazo ?>" placeholder="Prazo (meses)" class="w-full border p-2 rounded">
      <label>Taxa a.a. (%)</label>
      <input name="taxa" type="number" step="0.01" value="<?= $taxaAnual ?>" placeholder="Taxa a.a. (%)" class="w-full border p-2 rounded">
      <button class="px-4 py-2 bg-green-600 text-white rounded">Calcular</button>
    </form>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
    <div class="bg-white p-5 rounded shadow space-y-2">
      <h2 class="text-xl font-bold">Resultado</h2>
      <p><strong>Total projetado:</strong> R$ <?= number_format($total,2,",",".") ?></p>
      <p><strong>Total investido:</strong> R$ <?= number_format($investido,2,",",".") ?></p>
      <p><strong>Rendimento:</strong> R$ <?= number_format($rendimento,2,",",".") ?></p>
    </div>
    <?php endif; ?>
  </main>
</body>
</html>
