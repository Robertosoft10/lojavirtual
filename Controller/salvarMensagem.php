<?php
session_start();
include_once __DIR__. '/../Models/classMensagem.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $mensagem = new Mensagem();
    $salvar = $mensagem->salvarMensagem($_POST['nomeUsuario'], $_POST['emailUsuario'], $_POST['mensagemUsuario'], $_POST['dataMensagem']);
    if($salvar == true){
        $_SESSION['cadastro_mensagem_ok'] = "Cadastro realizado com sucesso!";
    header('location: ../View/contato.php');
}else{
    $_SESSION['cadastro_mensagem_erro'] = "Erro cadastro não realizado!";
    header('location: ../View/contato.php');
}
}
?>