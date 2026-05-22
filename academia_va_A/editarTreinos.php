
<?php
require_once "./config/db.php";

// 1. Pega o ID da URL
$id_alvo = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

// Se não tem ID, manda de volta pra lista
if (!$id_alvo) {
    header("Location: listarTreinos.php");
    exit;
}

// 2. Busca os dados desta pessoa específica
$sql = $pdo->prepare("SELECT * FROM treinos WHERE id = :id");
$sql->bindValue(':id', $id_alvo);
$sql->execute();

$treinos = $sql->fetch(PDO::FETCH_ASSOC);

// Se a pessoa não existir no banco (alguém digitou ID falso na URL)
if (!$treinos) {
    die("Treino não encontrado no sistema!");
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar Treino</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        form { max-width: 300px; display: flex; flex-direction: column; gap: 10px; }
        input { padding: 8px; }
        button { padding: 10px; background-color: #4CAF50; color: white; border: none; cursor: pointer;}
    </style>
</head>
<body>
      <h2>Editando: <?php echo $treinos['nome']; ?></h2>
      <h2>Editando: <?php echo $treinos['nome']; ?></h2>

    <!-- O formulário envia para atualizar.php via POST -->
    <form action="atualizarTreinos.php" method="POST">
        
        <!-- CAMPO INVISÍVEL: Guarda o ID para o sistema saber quem atualizar -->
        <input type="hidden" name="id" value="<?php echo $treinos['id']; ?>">

        <label>Dia da Semana:</label>
        <input type="text" name="dia_semana" value="<?php echo $treinos['dia_semana']; ?>" required>
        
        <label>Exercício:</label>
        <input type="text" name="exercicio" value="<?php echo $treinos['exercicio']; ?>" required>
        
        <label>Repetição:</label>
        <input type="text" name="repeticao" value="<?php echo $treinos['repeticao']; ?>" required>
        
        <button type="submit">Salvar Alterações</button>   
    </form>
    <br>
    <a href="listarTreinos.php">Cancelar e voltar</a>

</body>