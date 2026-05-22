<?php
require_once "./config/db.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $dia_semana = filter_input(INPUT_POST,'dia_semana',FILTER_SANITIZE_SPECIAL_CHARS);
    $exercicio = filter_input(INPUT_POST,'exercicio',FILTER_SANITIZE_SPECIAL_CHARS);
    $repeticao = filter_input(INPUT_POST,'repeticao',FILTER_SANITIZE_SPECIAL_CHARS);
    
    try{
        $sql= $pdo->prepare("INSERT INTO treinos(dia_semana, exercicio, repeticao) VALUES(:d,:e,:r)");
        
        $sql->bindValue(':d',$dia_semana);
        $sql->bindValue(':e',$exercicio);
        $sql->bindValue(':r',$repeticao);

        if($sql->execute()){
            echo "
            <html>
            <head>
                <meta charset='UTF-8'>
                <style>
                    body {
                        font-family: Times New Roman, sans-serif;
                        background: linear-gradient(135deg, rgb(21, 21, 21), #1a1a1a);
                        color: #fff;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100vh;
                        margin: 0;
                    }

                    .box {
                        background: #121212;
                        padding: 30px;
                        border-radius: 10px;
                        text-align: center;
                        box-shadow: 0 0 15px rgba(0,255,150,0.2);
                    }

                    h3 {
                        color: #52def6;
                        margin-bottom: 20px;
                        text-transform: capitalize;
                    }

                    a {
                        display: inline-block;
                        padding: 10px 15px;
                        background: #4bccf0;
                        color: #000;
                        text-decoration: none;
                        border-radius: 5px;
                        font-weight: bold;
                        transition: 0.3s;
                    }

                    a:hover {
                        background: #51b3f5;
                    }
                </style>
            </head>
            <body>
                <div class='box'>
                    <h3>Treino cadastrado com sucesso!</h3>
                    <a href='cadastrotreinos.php'>Cadastrar outro treino</a>
                </div>
            </body>
            <body>
                <div class='box'>
                    <a href='index.php'>Voltar ao início</a>
                </div>
            </body>
            </html>
            ";
        }

    } catch (PDOException $e) {
        echo "
        <html>
        <head>
            <meta charset='UTF-8'>
            <style>
                body {
                    font-family: Arial;
                    background: #1a1a1a;
                    color: #fff;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    height: 100vh;
                    margin: 0;
                }

                .erro {
                    background: #2a0000;
                    padding: 20px;
                    border-radius: 10px;
                    border: 1px solid red;
                    text-align: center;
                }

                h3 {
                    color: #ff4d4d;
                }
            </style>
        </head>
        <body>
            <div class='erro'>
                <h3>Erro ao salvar:</h3>
                <p>".$e->getMessage()."</p>
            </div>
        </body>
        </html>
        ";
    }

} else {
    header("Location: cadastrotreinos.php");
    exit;
}
?>