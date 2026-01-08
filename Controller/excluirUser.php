<?php
session_start();
include_once __DIR__. '/../Models/classUser.php';
  $idUser = $_GET['idUser'];
  $user = new User();
  if($user->deletaUser($idUser)){
     $_SESSION['deleta_usuario_acerto'] = "Registro deletado com sucesso!";
    header('location: ../Admin/usuarios.php');
}else{
    $_SESSION['deleta_usuario_erro'] = "Falha! Registro não deletado!";
    header('location: ../Admin/usuarios.php');
}
?>