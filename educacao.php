<?php include("conexao.php"); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <title>Educação Financeira</title>
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-slate-800">
  <!-- Header -->
  <header class="bg-white shadow p-4 flex justify-between">
    <h1 class="font-bold text-xl">Educação: Juros, Dívidas e Investimentos</h1>
    <nav class="space-x-4">
      <a href="index.php" class="hover:underline">Início</a>
      <a href="educacao.php" class="hover:underline">Educação</a>
    </nav>
  </header>

  <!-- Conteúdo -->
  <main class="max-w-5xl mx-auto p-6 space-y-8">
    <section class="bg-white rounded-xl shadow p-6 space-y-4">
      <h2 class="text-2xl font-bold">Juros simples vs. compostos</h2>
      <p class="text-slate-600">
        <strong>Juros simples</strong> incidem sempre sobre o valor inicial (capital).  
        Já <strong>juros compostos</strong> incidem sobre o saldo atualizado, ou seja, rendem sobre eles mesmos (juros sobre juros).
      </p>
      <p class="text-slate-600">
        Na prática: <span class="font-semibold">investimentos</span> usam juros compostos para crescer ao longo do tempo;  
        <span class="font-semibold">dívidas</span> com juros compostos crescem muito rápido se não forem pagas.
      </p>
    </section>

    <section class="bg-white rounded-xl shadow p-6 space-y-4">
      <h2 class="text-2xl font-bold">Como reduzir dívidas</h2>
      <ul class="list-disc pl-5 text-slate-600 space-y-1">
        <li>Liste todas as dívidas com taxas e prazos.</li>
        <li>Negocie juros menores e busque portabilidade.</li>
        <li>Priorize dívidas com maior taxa (avalanche) ou menor saldo (bola de neve).</li>
        <li>Evite o crédito rotativo do cartão; prefira parcelar com juros menores.</li>
      </ul>
    </section>

    <section class="bg-white rounded-xl shadow p-6 space-y-4">
      <h2 class="text-2xl font-bold">Organização do orçamento</h2>
      <p class="text-slate-600">
        Uma regra simples é a <strong>50-30-20</strong>:
      </p>
      <ul class="list-disc pl-5 text-slate-600">
        <li>50% para gastos essenciais (moradia, alimentação, transporte)</li>
        <li>30% para estilo de vida (lazer, desejos pessoais)</li>
        <li>20% para poupança, investimentos ou pagar dívidas</li>
      </ul>
    </section>

    <section class="bg-white rounded-xl shadow p-6 space-y-4">
      <h2 class="text-2xl font-bold">Materiais recomendados</h2>
      <ul class="list-disc pl-5 text-blue-600 space-y-2">
        <li><a href="https://www.bcb.gov.br/cidadaniafinanceira" target="_blank">Banco Central - Cidadania Financeira</a></li>
        <li><a href="https://www.gov.br/tesourodireto" target="_blank">Tesouro Direto</a></li>
        <li><a href="https://www.investidor.gov.br/" target="_blank">CVM - Portal do Investidor</a></li>
        <li><a href="https://www.serasa.com.br/ensina" target="_blank">Serasa Ensina</a></li>
      </ul>
      <p class="text-slate-500 text-sm">Abrirá em nova aba. Este site não incorpora os vídeos diretamente.</p>
    </section>

    <section class="bg-white rounded-xl shadow p-6 space-y-4">
      <h2 class="text-2xl font-bold">Glossário rápido</h2>
      <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-slate-600">
        <div>
          <dt class="font-semibold">CET</dt>
          <dd>Custo Efetivo Total do crédito (juros + taxas + impostos).</dd>
        </div>
        <div>
          <dt class="font-semibold">CDI</dt>
          <dd>Taxa de referência da renda fixa privada no Brasil.</dd>
        </div>
        <div>
          <dt class="font-semibold">IPCA</dt>
          <dd>Índice oficial de inflação usado no país.</dd>
        </div>
        <div>
          <dt class="font-semibold">Liquidez</dt>
          <dd>Facilidade de transformar um ativo em dinheiro.</dd>
        </div>
      </dl>
    </section>
  </main>
</body>
</html>
