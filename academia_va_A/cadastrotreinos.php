<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Treino</title>

    <style>
        body {
            font-family: Times New Roman, sans-serif;
            padding: 20px;
            background: linear-gradient(135deg, #0f0f0f, #1a1a1a);
            color: #fff;
        }

        h2 {
            text-align: center;
            color: #4cc2f8;
            margin-bottom: 20px;
        }

        form {
            max-width: 300px;
            margin: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 255, 150, 0.2);
        }

        label {
            font-size: 16px;
            color: #000000;
        }

        input {
            padding: 10px;
            border: 1px solid #333;
            border-radius: 5px;
            background: #1e1e1e;
            color: #fff;
            transition: 0.3s;
        }

        input:focus {
            border-color: #0000ff;
            outline: none;
            box-shadow: 0 0 5px #48a5e8;
        }

        button {
            margin-top: 10px;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #3fc3eb;
            color: #ffffff;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #ffffff;
        }
    </style>
</head>

<body>
    <h2>Novo Treino</h2>

    <form action="cadastrartreinos.php" method="POST">
        <label>Dia da semana:</label>
        <input type="text" name="dia_semana" required>

        <label>Exercício:</label>
        <input type="text" name="exercicio" required>

        <label>Repetição:</label>
        <input type="text" name="repeticao" required>

        <button type="submit">Salvar Treino</button>   
    </form>
</body>
</html>