<?php
session_start();
include_once __DIR__. '/../Models/classCategoria.php';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idCategoria'])){
    $categoria = new Categoria();
    $atualiza = $categoria->atualizaCategoria($_POST['idCategoria'], $_POST['categoria']);
    if($atualiza == true){
        $_SESSION['atualiza_categoria_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../Admin/categorias.php');
}else{
    $_SESSION['atualiza_categoria_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../Admin/categorias.php');
}
}
?>