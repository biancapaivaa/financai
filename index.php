<?php 
include("conexao.php");

// Buscar transações no banco
$sql = "SELECT * FROM transacoes ORDER BY data DESC";
$result = $conn->query($sql);

// Calcular entradas, saídas e total
$entradas = 0;
$saidas = 0;
$transacoes = [];

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $valor = (float)$row['valor'];
    if ($valor > 0) {
      $entradas += $valor;
    } else {
      $saidas += $valor;
    }
    $transacoes[] = $row;
  }
}
$total = $entradas + $saidas;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Finançai - Homepage</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-slate-800">
  <header class="bg-white shadow p-4 flex justify-between items-center">
  <div class="flex items-center space-x-2">
    <img src="logo.png" alt="Logo" class="h-10 w-10">
    <h1 class="font-bold text-xl">FinançAi</h1>
  </div>
  <nav class="flex space-x-4">
    <a href="index.php" class="hover:underline">Início</a>
    <a href="despesas.php" class="hover:underline">Despesas</a>
    <a href="financiamento.php" class="hover:underline">Financiamento</a>
    <a href="investimentos.php" class="hover:underline">Investimentos</a>
    <a href="educacao.php" class="hover:underline">Educação</a>
  </nav>
</header>


  <main class="max-w-5xl mx-auto p-6 space-y-8">
    <h2 class="text-3xl font-extrabold">Bem-vindo(a)</h2>
    <p class="text-lg text-slate-600">
      Este projeto integra conceitos de <strong>Matemática Financeira</strong> e <strong>Desenvolvimento de Sistemas</strong>. 
      Use as páginas abaixo para navegar.
    </p>

    <!-- CARDS DE RESUMO -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
      <div class="p-5 bg-white rounded-xl shadow border-l-4 border-green-500">
        <h3 class="text-slate-500 font-medium">Entradas</h3>
        <p class="text-2xl font-bold text-green-600">
          R$ <?= number_format($entradas, 2, ',', '.') ?>
        </p>
      </div>
      <div class="p-5 bg-white rounded-xl shadow border-l-4 border-red-500">
        <h3 class="text-slate-500 font-medium">Saídas</h3>
        <p class="text-2xl font-bold text-red-600">
          R$ <?= number_format($saidas, 2, ',', '.') ?>
        </p>
      </div>
      <div class="p-5 rounded-xl shadow <?= $total < 0 ? 'bg-red-600 text-white' : 'bg-green-600 text-white' ?>">
        <h3 class="font-medium">Total</h3>
        <p class="text-2xl font-bold">
          R$ <?= number_format($total, 2, ',', '.') ?>
        </p>
      </div>

    </div>

    <!-- BOTÃO DE NOVA TRANSAÇÃO -->
    <div>
      <a href="nova_transacao.php" class="btn bg-green-500 text-white px-4 py-2 rounded-lg shadow hover:bg-green-600">
        + Nova Transação
      </a>
    </div>

    <!-- TABELA DE TRANSAÇÕES -->
    <div class="overflow-x-auto bg-white shadow rounded-xl">
      <table class="min-w-full">
        <thead>
          <tr>
            <th>Descrição</th>
            <th>Valor</th>
            <th>Data</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <?php if (count($transacoes) > 0): ?>
            <?php foreach ($transacoes as $t): ?>
              <tr>
                <td><?= htmlspecialchars($t['descricao']) ?></td>
                <td class="<?= $t['valor'] > 0 ? 'text-green-600' : 'text-red-600' ?> font-medium">
                  R$ <?= number_format($t['valor'], 2, ',', '.') ?>
                </td>
                <td><?= date("d/m/Y", strtotime($t['data'])) ?></td>
                <td>
                  <a href="excluir.php?id=<?= $t['id'] ?>" class="text-red-500 font-bold">−</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr>
              <td colspan="4" class="text-center text-slate-500 py-4">Nenhuma transação cadastrada.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- LINKS DAS SEÇÕES -->
    <div class="grid sm:grid-cols-2 gap-6">
      <a href="despesas.php" class="p-5 rounded-xl bg-white shadow hover:shadow-lg">
        <h3 class="font-bold">Gerenciador de Despesas</h3>
        <p class="text-slate-500">Controle seu orçamento mensal.</p>
      </a>
      <a href="financiamento.php" class="p-5 rounded-xl bg-white shadow hover:shadow-lg">
        <h3 class="font-bold">Simulador de Financiamento</h3>
        <p class="text-slate-500">Compare parcelas e juros.</p>
      </a>
      <a href="investimentos.php" class="p-5 rounded-xl bg-white shadow hover:shadow-lg">
        <h3 class="font-bold">Simulador de Investimentos</h3>
        <p class="text-slate-500">Projete seu rendimento futuro.</p>
      </a>
      <a href="educacao.php" class="p-5 rounded-xl bg-white shadow hover:shadow-lg">
        <h3 class="font-bold">Educação Financeira</h3>
        <p class="text-slate-500">Aprenda sobre dívidas, juros e boas práticas.</p>
      </a>
    </div>
  </main>
</body>
</html>
