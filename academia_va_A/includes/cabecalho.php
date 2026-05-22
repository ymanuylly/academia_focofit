<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FocoFit Academia</title>

    <style>
        body {
            margin: 0;
            font-family: Time New Roman, sans-serif;
            background-color: #111;
            color: #fff;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 40px;
            background-color: #000;
            border-bottom: 2px solid #000000f3;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: bold;
            color: #ffffff;
        }

        nav a {
            margin: 0 15px;
            text-decoration: none;
            color: #fff;
            transition: 0.3s;
        }

        nav a:hover {
            color: #000000;
        }

        .btn {
            padding: 10px 20px;
            background-color: #000607;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #000b0c;
        }

        /* Responsivo */
        @media (max-width: 768px) {
            nav {
                display: none;
            }
        }
    </style>
</head>
<body>

<header>
    <div class="logo">FocoFit Academia</div>

    <nav>
        <a href="#">Planos</a>
        <a href="listarTreinos.php">Treinos</a>
        <a href="#">Contato</a>
    </nav>

    <a href="cadastrar.php" class="btn">Cadastrar-se</a>
</header>

</body>
</html>