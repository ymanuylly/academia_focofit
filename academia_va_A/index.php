<?php
require_once "./config/db.php";
?>

<?php
include_once "./includes/cabecalho.php";

?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Academia FocoFit</title>

    <style>
        body {
            margin: 0;
            font-family: Times New Roman , sans-serif;
            background-color: #111;
            color: #fff;
        }

        header {
            background: linear-gradient(90deg, #5becff, #15b0bb);
            padding: 20px;
            text-align: center;
        }

        header h1 {
            margin: 0;
            font-size: 2.5rem;
            letter-spacing: 2px;
        }

        .hero {
            height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            background: url('https://images.unsplash.com/photo-1558611848-73f7eb4001a1') no-repeat center/cover;
        }

        .hero h2 {
            font-size: 3rem;
            background-color: rgba(0,0,0,0.6);
            padding: 20px;
            border-radius: 10px;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            background-color: #43d9f3;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
            transition: 0.3s;
        }

        .btn:hover {
            background-color: #41e7f3;
        }
    </style>
</head>
<body>

<section class="hero">
    <div>
        <h2>Foque no objetivo e ignore as desculpas.</h2>
        <a href="login.php" class="btn">Começar Agora</a>
    </div>
</section>

</body>
</html>
<?php
include_once "./includes/menu.php";
include_once "./includes/rodape.php";
?>