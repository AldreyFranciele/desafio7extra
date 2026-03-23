<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Sistema de Login</title>
    <style>body { font-family: sans-serif; padding: 20px; }</style>
</head>
<body>

<?php
require_once 'SistemaLogin.php';

// Criando usuário admin com senha 1234
$login = new SistemaLogin("admin", "1234");

echo "<h1>Simulação de Acesso</h1>";

// Tentativa 1: Usuário errado
$login->exibirStatus("user", "1234");

// Tentativa 2: Senha errada
$login->exibirStatus("admin", "0000");

// Tentativa 3: Senha errada
$login->exibirStatus("admin", "9999");

// Tentativa 4: Bloqueio (3 erros anteriores)
$login->exibirStatus("admin", "1234");

// Resetando para teste de sucesso (apenas para demonstração)
$login2 = new SistemaLogin("admin", "1234");
$login2->exibirStatus("admin", "1234");
?>

</body>
</html>







