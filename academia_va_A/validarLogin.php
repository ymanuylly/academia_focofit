<?php
declare(strict_types=1);

session_start();

require_once __DIR__ . "/config/db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$cpf = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_SPECIAL_CHARS);
$senhaDigitada = $_POST['senha'] ?? '';

if (!$cpf || !$senhaDigitada) {
    echo "<div class='container'>
            <h2>Erro: CPF e senha são obrigatórios.</h2>
            <a href='login.php'>Voltar</a>
          </div>";
    exit;
}

$sql = $pdo->prepare("SELECT * FROM users WHERE cpf = :cpf LIMIT 1");
$sql->bindValue(':cpf', $cpf);
$sql->execute();

$usuario = $sql->fetch(PDO::FETCH_ASSOC);

if ($usuario && password_verify($senhaDigitada, $usuario['senha'])) {

    $_SESSION['usuario_id']   = $usuario['id'];
    $_SESSION['usuario_nome'] = $usuario['nome'];

    header("Location: painel.php");
    exit;
}

// ERRO COM FUNDO PRETO E CENTRALIZADO
echo "
<!DOCTYPE html>
<html lang='pt-br'>
<head>
<meta charset='UTF-8'>
<title>Acesso Negado</title>

<style>
    body {
        margin: 0;
        padding: 0;
        background: #000;
        color: #fff;
        font-family: Arial, sans-serif;

        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        text-align: center;
    }

    .box {
        padding: 30px;
        border: 1px solid #333;
        border-radius: 12px;
        background: #111;
        box-shadow: 0 0 20px rgba(255,255,255,0.05);
    }

    h2 {
        color: #e74c3c;
        margin-bottom: 10px;
    }

    a {
        display: inline-block;
        margin-top: 15px;
        padding: 10px 18px;
        background: #3498db;
        color: #fff;
        text-decoration: none;
        border-radius: 8px;
        transition: 0.3s;
    }

    a:hover {
        background: #2980b9;
    }
</style>

</head>
<body>

<div class='box'>
    <h2>Acesso Negado</h2>
    <p>CPF ou senha incorretos.</p>
    <a href='login.php'>Tentar novamente</a>
</div>

</body>
</html>
";