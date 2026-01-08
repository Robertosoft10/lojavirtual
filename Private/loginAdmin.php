<?php
session_start();
include_once __DIR__. '/../Models/classUser.php';
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $user = new User();
    if($user->loginUser($_POST['emailUser'], $_POST['senhaUser'])){
      $_SESSION['usuarioLogado'] = "Login efetuado com sucesso!";
        header('location: ../Admin/itens.php');
        exit();
    }else{
        $_SESSION['loginErro'] = "Falha! Usuário ou senha invalido";
          header('location: ../Admin/index.php');
        exit();
    }
}
?>