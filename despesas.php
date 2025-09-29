<?php
include("conexao.php");

// Inserir nova despesa
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descricao = $_POST['descricao'];
    $valor     = $_POST['valor'];
    $data      = $_POST['data'];
    $categoria = $_POST['categoria'];
    $metodo    = $_POST['metodo'];

    $sql = "INSERT INTO despesas (descricao, valor, data, categoria, metodo) 
            VALUES ('$descricao','$valor','$data','$categoria','$metodo')";
    $conn->query($sql);
}

// Listar despesas
$result = $conn->query("SELECT * FROM despesas ORDER BY data DESC");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Gerenciador de Despesas</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-slate-800">
  <header class="bg-white shadow p-4 flex justify-between">
    <h1 class="font-bold text-xl">Gerenciador de Despesas</h1>
    <nav class="space-x-4">
      <a href="index.php" class="hover:underline">Início</a>
      <a href="despesas.php" class="hover:underline">Despesas</a>
    </nav>
  </header>

  <main class="max-w-4xl mx-auto p-6 space-y-6">
    <form method="POST" class="bg-white p-5 rounded shadow space-y-3">
      <h2 class="text-xl font-bold">Adicionar Despesa</h2>
      <input name="descricao" required placeholder="Descrição" class="w-full border p-2 rounded">
      <input name="valor" type="number" step="0.01" required placeholder="Valor (R$)" class="w-full border p-2 rounded">
      <input name="data" type="date" required class="w-full border p-2 rounded">
      <select name="categoria" class="w-full border p-2 rounded">
        <option>Moradia</option><option>Alimentação</option><option>Transporte</option>
        <option>Saúde</option><option>Lazer</option><option>Educação</option><option>Outros</option>
      </select>
      <select name="metodo" class="w-full border p-2 rounded">
        <option>Dinheiro</option><option>Cartão Débito</option><option>Cartão Crédito</option><option>PIX</option>
      </select>
      <button class="px-4 py-2 bg-blue-600 text-white rounded">Salvar</button>
    </form>

    <h2 class="text-xl font-bold">Despesas cadastradas</h2>
    <table class="w-full bg-white rounded shadow text-sm">
      <thead class="bg-gray-100">
        <tr>
          <th class="p-2">Data</th><th class="p-2">Descrição</th><th class="p-2">Categoria</th>
          <th class="p-2">Método</th><th class="p-2">Valor</th>
        </tr>
      </thead>
      <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr class="border-t">
          <td class="p-2"><?= $row['data'] ?></td>
          <td class="p-2"><?= $row['descricao'] ?></td>
          <td class="p-2"><?= $row['categoria'] ?></td>
          <td class="p-2"><?= $row['metodo'] ?></td>
          <td class="p-2">R$ <?= number_format($row['valor'], 2, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </main>
</body>
</html>
