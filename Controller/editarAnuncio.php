<?php
session_start();
include_once __DIR__. '/../Models/classAnuncios.php';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idAnuncio'])){
    $anuncio = new Anuncio();
    $atualiza = $anuncio->atualizaAnuncio($_POST['idAnuncio'], $_POST['mensagem'], $_POST['anuncio'], $_POST['desconto']);
    if($atualiza == true){
        $_SESSION['atualiza_anuncio_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../Admin/anuncios.php');
}else{
    $_SESSION['atualiza_anuncio_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../Admin/anuncios.php');
}
}
?>