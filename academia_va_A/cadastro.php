<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Usuário</title>

    <style>
        body {
            font-family: Times New Roman , sans-serif;
            padding: 20px;
            background: linear-gradient(135deg, #0f0f0f, #1a1a1a);
            color: #fff;
        }

        h2 {
            text-align: center;
            color: rgb(95, 220, 255);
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
            border: 1px solid #000000;
            border-radius: 5px;
            background: #1e1e1e;
            color: #ffffff;
            transition: 0.3s;
        }

        input:focus {
            border-color: #3429d3;
            outline: none;
            box-shadow: 0 0 5px #3cafe9;
        }

        button {
            margin-top: 10px;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: rgb(95, 220, 255);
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
    <h2>Novo Usuário</h2>

    <form action="cadastrar.php" method="POST">
        <label>Nome do Usuário:</label>
        <input type="text" name="nome" required>

        <label>Telefone: </label>
        <input type="text" name="telefone" required>

        <label>CPF: </label>
        <input type="text" name="cpf" required>
        
        <label> Senha: </label>
        <input type="password" name="senha" required>

        <button type="submit">Salvar Usuário</button>   
    </form>
</body>
</html>