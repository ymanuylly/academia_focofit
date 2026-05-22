<?php
require_once "./config/db.php";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $nome = filter_input(INPUT_POST,'nome',FILTER_SANITIZE_SPECIAL_CHARS);
    $cpf = filter_input(INPUT_POST,'cpf',FILTER_SANITIZE_SPECIAL_CHARS);
    $telefone = filter_input(INPUT_POST,'telefone',FILTER_SANITIZE_SPECIAL_CHARS);
    $senha = $_POST['senha'];
    $hash_senha = password_hash($senha, PASSWORD_DEFAULT);
    
    try{
        $sql= $pdo->prepare("INSERT INTO users(nome, telefone, cpf, senha) VALUES(:n,:t,:c,:s)");
        
        $sql->bindValue(':n',$nome);
        $sql->bindValue(':t',$telefone);
        $sql->bindValue(':c',$cpf);
        $sql->bindValue(':s',$hash_senha);
        

        if($sql->execute()){
            echo "
            <html>
            <head>
                <meta charset='UTF-8'>
                <style>
                    body {
                        font-family: Times New Roman, sans-serif;
                        background: linear-gradient(135deg, #0f0f0f, #1a1a1a);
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
                        color: #4fa4ee;
                        margin-bottom: 20px;
                    }

                    a {
                        display: inline-block;
                        padding: 10px 15px;
                        background: #44a2e6;
                        color: #000;
                        text-decoration: none;
                        border-radius: 5px;
                        font-weight: bold;
                        transition: 0.3s;
                    }

                    a:hover {
                        background: #5aacef;
                    }
                </style>
            </head>
            <body>
                <div class='box'>
                    <h3>Usuário cadastrado com sucesso!</h3>
                    <a href='cadastro.php'>Cadastrar outro usuário</a>
                    <a href='index.php'> Voltar ao início</a>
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
                }

                .erro {
                    background: #ffffff;
                    padding: 20px;
                    border-radius: 10px;
                    border: 1px solid red;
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
    header("Location: cadastro.php");
    exit;
}
?>