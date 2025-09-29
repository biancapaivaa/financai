<?php 
include("conexao.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $descricao = $_POST['descricao'];
    $valor = $_POST['valor'];
    $data = $_POST['data'];

    $sql = "INSERT INTO transacoes (descricao, valor, data) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sds", $descricao, $valor, $data);

    if ($stmt->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Erro: " . $conn->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Nova Transação</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-slate-800">
  <main class="max-w-lg mx-auto mt-12 bg-white shadow p-6 rounded-xl space-y-4">
    <h2 class="text-2xl font-bold">Adicionar Nova Transação</h2>
    <form method="POST" class="space-y-4">
      <div>
        <label class="block font-medium">Descrição</label>
        <input type="text" name="descricao" required class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block font-medium">Valor (use negativo para saída)</label>
        <input type="number" step="0.01" name="valor" required class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block font-medium">Data</label>
        <input type="date" name="data" required class="w-full border rounded p-2">
      </div>
      <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600">Salvar</button>
      <a href="index.php" class="ml-2 text-slate-600 hover:underline">Cancelar</a>
    </form>
  </main>
</body>
</html>
