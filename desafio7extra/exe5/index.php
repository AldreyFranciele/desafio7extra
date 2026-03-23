<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Desempenho Vendas</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>

<?php
require_once 'DesempenhoVendas.php';

$metaMes = 10000.00;

// Vendedor A: Atingiu meta (Vendeu 15k)
$vendA = new DesempenhoVendas("Carlos Souza", 2000.00, 15000.00);

// Vendedor B: Não atingiu meta (Vendeu 8k)
$vendB = new DesempenhoVendas("Ana Pereira", 2000.00, 8000.00);

echo "<h1>Relatório de Comissões</h1>";
echo "<p>Meta do mês: R$ " . number_format($metaMes, 2) . "</p>";

$vendA->exibirContraCheque($metaMes);
$vendB->exibirContraCheque($metaMes);
?>

</body>
</html>













