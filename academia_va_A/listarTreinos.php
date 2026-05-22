<?php
require_once "./config/db.php";

$sql = $pdo->prepare("SELECT * FROM treinos");
$sql->execute();
$lista = $sql->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Lista de Treinos</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Times New Roman', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #6fb9f7fa, #1f41d8);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .container {
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        width: 100%;
        max-width: 800px;
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 10px;
        text-align: center;
    }

    th {
        background: #67b6f7;
        color: white;
        padding: 12px;
        text-transform: uppercase;
        font-size: 14px;
    }

    td {
        padding: 12px;
        border-bottom: 1px solid #3bbdfa;
    }

    tr:hover {
        background-color: #98ccf7;
    }

    .mensagem {
        text-align: center;
        margin-top: 20px;
        color: #000000;
        font-size: 16px;
    }

    .link {
        display: block;
        text-align: center;
        margin-top: 25px;
        text-decoration: none;
        background: #54befc;
        color: white;
        padding: 12px;
        border-radius: 8px;
        transition: 0.3s;
        font-weight: bold;
    }

    .link:hover {
        background: #4663e6;
        transform: scale(1.05);
    }

    /* Estilo para os botões da tabela */
    .btn-editar {
        color: white;
        background-color: #4CAF50;
        padding: 5px 10px;
        text-decoration: none;
        border-radius: 3px;
    }
    .btn-excluir {
        color: white;
        background-color: #f44336;
        padding: 5px 10px;
        text-decoration: none;
        border-radius: 3px;
    }

</style>
</head>

<body>

<div class="container">
    <h2>Lista de Treinos</h2>

    <?php if (count($lista) > 0): ?>
        <table>
            <tr>
                <th>ID</th>
                <th>Dia da Semana</th>
                <th>Exercicio</th>
                <th>Repetição</th>
                <th>Ações</th>
            </tr>

            <?php foreach ($lista as $treino): ?>
                <tr>
                    <td><?= $treino['id']; ?></td>
                    <td><?= $treino['dia_semana']; ?></td>
                    <td><?= $treino['exercicio']; ?></td>
                    <td><?= $treino['repeticao']; ?></td>
                    <td>
                        <a class="btn-editar" href="editarTreinos.php?id=<?php echo $usuario['id']; ?>">Editar</a>
                        <a class="btn-excluir" href="excluirTreinos.php?id=<?php echo $usuario['id']; ?>" onclick="return confirm('Tem certeza que deseja apagar?');">Excluir</a>
                 </td>
                </tr>
            <?php endforeach; ?>
        </table>
    <?php else: ?>
        <p class="mensagem">Nenhum treino cadastrado.</p>
    <?php endif; ?>

    <a class="link" href="cadastrotreinos.php">+ Cadastrar novo treino</a>
</div>

</body>
</html>