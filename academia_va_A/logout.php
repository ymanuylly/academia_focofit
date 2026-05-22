<?php
    session_start (); //1-Identifica a sessão atual
    session_destroy(); //2-Destrói todos os dados da sessão

    //3-Redireciona de volta para a tela de login 

    header("Location:login.php");
    exit;
?>