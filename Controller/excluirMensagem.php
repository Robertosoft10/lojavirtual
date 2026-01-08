<?php
session_start();
include_once __DIR__. '/../Models/classMensagem.php';
  $idMensagem = $_GET['idMensagem'];
  $mensagem = new Mensagem();
  if($mensagem->deletaMensagem($idMensagem)){
     $_SESSION['deleta_mensagem_acerto'] = "Registro deletado com sucesso!";
    header('location: ../Admin/mensagens.php');
}else{
    $_SESSION['deleta_mensagem_erro'] = "Falha! Registro não deletado!";
    header('location: ../Admin/mensagens.php');
}
?>