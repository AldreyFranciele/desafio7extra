<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Locadora Dinâmica</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>

<?php
require_once 'LocadoraVeiculo.php';

// Simulação dinâmica de dados
$carro1 = new LocadoraVeiculo("Fiat Uno", 100.00, 10000, 10150); // 150km rodados
$carro2 = new LocadoraVeiculo("Honda Civic", 250.00, 50000, 50400); // 400km rodados

// Parâmetros da locadora: Limite grátis de 100km/dia, R$ 2,00 por km excedente
$limiteGratisTotal = 100; 
$valorExcedente = 2.00;

echo "<h1>Relatório de Locação</h1>";

// Gerando faturas
$carro1->gerarFatura(3, $limiteGratisTotal, $valorExcedente); // 3 dias
$carro2->gerarFatura(2, $limiteGratisTotal, $valorExcedente); // 2 dias
?>

</body>
</html>


