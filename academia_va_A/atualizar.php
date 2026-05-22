<?php
require_once "./config/db.php";

// 1. Só continua se a pessoa clicou no botão (veio por POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {

  // 2. Captura os dados novos (incluindo o ID escondido)
  $id    = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
  $nome  = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
  $telefone = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
  $cpf   = filter_input(INPUT_POST, 'cpf', FILTER_SANITIZE_SPECIAL_CHARS);
    
  // 3. Valida se o ID chegou certinho
    if ($id) {
        try {
            // Comando UPDATE atualizando os 3 campos do ALVO (WHERE id = :id)
            $sql = $pdo->prepare("UPDATE users SET nome = :n, telefone = :t, cpf = :c WHERE id = :id");
            
            // Troca as etiquetas pelos dados preenchidos
            $sql->bindValue(':n', $nome);
            $sql->bindValue(':t', $telefone);
            $sql->bindValue(':c', $cpf);
            $sql->bindValue(':id', $id);

            $sql->execute();
            
        } catch (PDOException $e) {
            die("Erro ao atualizar: " . $e->getMessage());
        }
    }
    		// 4. Redireciona para a lista após atualizar
    header("Location: listarUsuario.php");
    exit;

} else {
    // Se acessarem o arquivo direto pela URL
    header("Location: listarUsuario.php");
    exit;
}