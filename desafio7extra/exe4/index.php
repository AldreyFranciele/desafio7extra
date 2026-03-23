<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Clube de Fidelidade</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>

<?php
require_once 'ClubeFidelidade.php';

// Cliente inicia com 0 pontos
$cliente = new ClubeFidelidade("Maria Silva");

// Simulação de Compras
$cliente->setValorCompra(150.00); // Compra 1
$ganhos1 = $cliente->converterParaPontos();
echo "<p>Compra de R$ 150,00 gerou {$ganhos1} pontos.</p>";

$cliente->setValorCompra(65.00); // Compra 2
$ganhos2 = $cliente->converterParaPontos();
echo "<p>Compra de R$ 65,00 gerou {$ganhos2} pontos.</p>";

// Tentativa de Resgate
echo "<p><strong>Tentativa de resgate (Custo 20 pontos):</strong> " . $cliente->aplicarResgate(20) . "</p>";

// Tentativa de Resgate Falho
echo "<p><strong>Tentativa de resgate (Custo 500 pontos):</strong> " . $cliente->aplicarResgate(500) . "</p>";

// Exibir Extrato Final
$cliente->extrato();
?>

</body>
</html>













