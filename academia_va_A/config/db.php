<?php

$host = "localhost";
$db_name = "db_academia_va";
$username = "root"; 
$password = "";
try{
    $pdo = new PDO("mysql:host=$host;dbname=$db_name",$username, $password);

//configurarerros
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    //echo "Conectado com sucesso!";
}catch (PDOException $e) {
    echo "Erro na conexão:" . $e->getMessage();
}