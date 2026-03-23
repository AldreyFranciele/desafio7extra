<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Conta Restaurante</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>

<?php
require_once 'PedidoRestaurante.php';

// Cenário 1: Mesa comum
$mesa1 = new PedidoRestaurante(150.00, 3); // R$150 consumo, 3 pessoas
$mesa1->adicionarCouvert(15.00); // Adiciona couvert artístico

// Cenário 2: Mesa com taxa diferente (ex: 12%)
$mesa2 = new PedidoRestaurante(300.00, 5, 12); 
$mesa2->adicionarCouvert(30.00);

echo "<h1>Contas da Noite</h1>";

$mesa1->exibirConta();
$mesa2->exibirConta();
?>

</body>
</html>