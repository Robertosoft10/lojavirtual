<?php
session_start();
include_once __DIR__. '/../Models/classUser.php';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['nomeUser'])){
    $user = new User();
    $atualiza = $user->atualizaUser($_POST['idUser'], $_POST['nomeUser'],  $_POST['cpfUser'],  $_POST['emailUser'], $_POST['senhaUser']);
    if($atualiza == true){
        $_SESSION['atualiza_usuario_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../Admin/usuarios.php');
}else{
    $_SESSION['atualiza_usuario_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../Admin/usuarios.php');
}
}
?>