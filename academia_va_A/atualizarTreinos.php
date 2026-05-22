<?php
require_once "./config/db.php";

// 1. Só continua se a pessoa clicou no botão (veio por POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // 2. Captura os dados novos (incluindo o ID escondido)
  $id    = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
  $dia_semana  = filter_input(INPUT_POST, 'dia_semana', FILTER_SANITIZE_SPECIAL_CHARS);
  $exercicio = filter_input(INPUT_POST, 'exercicio', FILTER_SANITIZE_SPECIAL_CHARS);
  $repeticao   = filter_input(INPUT_POST, 'repeticao', FILTER_SANITIZE_SPECIAL_CHARS);
    
  // 3. Valida se o ID chegou certinho
    if ($id) {
        try {
            // Comando UPDATE atualizando os 3 campos do ALVO (WHERE id = :id)
            $sql = $pdo->prepare("UPDATE treinos SET dia_semana = :d, exercicio = :e, repeticao = :r WHERE id = :id");
            
            // Troca as etiquetas pelos dados preenchidos
            $sql->bindValue(':d', $dia_semana);
            $sql->bindValue(':e', $exercicio);
            $sql->bindValue(':r', $repeticao);
            $sql->bindValue(':id', $id);

            $sql->execute();
            
        } catch (PDOException $e) {
            die("Erro ao atualizar: " . $e->getMessage());
        }
    }
    		// 4. Redireciona para a lista após atualizar
    header("Location: listarTreinos.php");
    exit;

} else {
    // Se acessarem o arquivo direto pela URL
    header("Location: listarTreinos.php");
    exit;
}