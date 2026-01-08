<?php
session_start();
include_once __DIR__. '/../Models/classUser.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $user = new User();
    $salvar = $user->salvarUser($_POST['nomeUser'], $_POST['cpfUser'], $_POST['emailUser'], $_POST['senhaUser'], $_POST['dataUser']);
    if($salvar == true){
        $_SESSION['usuario_inicial_ok'] = "Cadastro realizado com sucesso!";
    header('location: ../Admin/usuarios.php');
}else{
    $_SESSION['usuario_inicial_erro'] = "Erro cadastro não realizado!";
    header('location: ../Admin/usuarios.php');
}
}
?>