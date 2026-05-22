<?php
// 1. Conexão com o banco
require_once "./config/db.php";

// 2. Pega o ID que veio na URL (Ex: excluirTreinos.php?id=5)
$id_alvo = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

// 3. Se um ID válido chegou, faz a exclusão
if ($id_alvo) {
  try {
    // Comando DELETE sempre com WHERE para não apagar o banco todo!
    $sql = $pdo->prepare("DELETE FROM treinos WHERE id = :id");
    $sql->bindValue(':id', $id_alvo);
    $sql->execute();
  } catch (PDOException $e) {
    // Se der erro (ex: banco fora do ar), o script para e avisa
        die("Erro ao excluir: " . $e->getMessage());
  }
}

// 4. Redireciona de volta para a lista (quer tenha dado certo ou não)
header("Location: listarTreinos.php");
exit;
?>