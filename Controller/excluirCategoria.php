<?php
session_start();
include_once __DIR__. '/../Models/classCategoria.php';
  $idCategoria = $_GET['idCategoria'];
  $categoria = new Categoria();
  if($categoria->deletaCategoria($idCategoria)){
     $_SESSION['deleta_categoria_acerto'] = "Registro deletado com sucesso!";
    header('location: ../Admin/categorias.php');
}else{
    $_SESSION['deleta_categoria_erro'] = "Falha! Registro não deletado!";
    header('location: ../Admin/categorias.php');
}
?>