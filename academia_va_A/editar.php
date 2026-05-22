<?php
require_once "./config/db.php";

// 1. Pega o ID da URL
$id_alvo = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

// Se não tem ID, manda de volta pra lista
if (!$id_alvo) {
    header("Location: listarUsuario.php");
    exit;
}

// 2. Busca os dados desta pessoa específica
$sql = $pdo->prepare("SELECT * FROM users WHERE id = :id");
$sql->bindValue(':id', $id_alvo);
$sql->execute();

$usuario = $sql->fetch(PDO::FETCH_ASSOC);

// Se a pessoa não existir no banco (alguém digitou ID falso na URL)
if (!$usuario) {
    die("Usuário não encontrado no sistema!");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuário</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { max-width: 300px; display: flex; flex-direction: column; gap: 10px; }
        input { padding: 8px; }
        button { padding: 10px; background-color: #4CAF50; color: white; border: none; cursor: pointer;}
    </style>
</head>
<body>
      <h2>Editando: <?php echo $usuario['nome']; ?></h2>
      <h2>Editando: <?php echo $usuario['nome']; ?></h2>

    <!-- O formulário envia para atualizar.php via POST -->
    <form action="atualizar.php" method="POST">
        
        <!-- CAMPO INVISÍVEL: Guarda o ID para o sistema saber quem atualizar -->
        <input type="hidden" name="id" value="<?php echo $usuario['id']; ?>">

        <label>Nome do Usuário:</label>
        <input type="text" name="nome" value="<?php echo $usuario['nome']; ?>" required>
        
        <label>Telefone:</label>
        <input type="text" name="telefone" value="<?php echo $usuario['telefone']; ?>" required>
        
        <label>CPF:</label>
        <input type="text" name="cpf" value="<?php echo $usuario['cpf']; ?>" required>
        
        <button type="submit">Salvar Alterações</button>   
    </form>
    <br>
    <a href="listarUsuario.php">Cancelar e voltar</a>

</body>