<?php
session_start();
include_once __DIR__. '/../Models/classCategoria.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $categoria = new Categoria();
    $salvar = $categoria->salvarCategoria($_POST['categoria'], $_POST['dataCategoria']);
    if($salvar == true){
        $_SESSION['cadastro_categoria_ok'] = "Cadastro realizado com sucesso!";
    header('location: ../Admin/categorias.php');
}else{
    $_SESSION['cadastro_categoria_erro'] = "Erro cadastro não realizado!";
    header('location: ../Admin/categorias.php');
}
}
?>