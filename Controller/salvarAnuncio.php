<?php
session_start();
include_once __DIR__. '/../Models/classAnuncios.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $anuncio = new Anuncio();
    $salvar = $anuncio->salvarAnuncio($_POST['mensagem'], $_POST['anuncio'], $_FILES['imagemSite'], $_POST['desconto'], $_POST['dataAnuncio']);
    if($salvar == true){
        $_SESSION['cadastro_anincio_ok'] = "Cadastro realizado com sucesso!";
    header('location: ../Admin/anuncios.php');
}else{
    $_SESSION['cadastro_anincio_erro'] = "Erro cadastro não realizado!";
    header('location: ../Admin/anuncios.php');
}
}
?>