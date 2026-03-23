<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Monitor de Energia</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>

<?php
require_once 'MonitorEnergia.php';

// Cenário 1: Banda Verde (Mais barata)
$conta1 = new MonitorEnergia(5000, 5200, 'Verde'); // 200 KWh

// Cenário 2: Banda Vermelha (Mais cara)
$conta2 = new MonitorEnergia(3000, 3200, 'Vermelha'); // 200 KWh

// Cenário 3: Banda Amarela
$conta3 = new MonitorEnergia(1000, 1150, 'Amarela'); // 150 KWh

echo "<h1>Simulação de Contas de Luz</h1>";

$conta1->exibirFatura();
$conta2->exibirFatura();
$conta3->exibirFatura();
?>

</body>
</html>