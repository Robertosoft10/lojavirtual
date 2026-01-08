<?php
session_start();
include_once __DIR__. '/../Models/classItem.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $item = new Item();
    $salvar = $item->salvaritem($_POST['nomeItem'], $_POST['precoItem'], $_POST['valorItem'], $_POST['quantidade'], $_POST['genero'], $_POST['categoriaItem'], $_FILES['fotoItem'], $_POST['descricao'], $_POST['dataItem']);
    if($salvar == true){
        $_SESSION['cadastro_item_ok'] = "Cadastro realizado com sucesso!";
    header('location: ../Admin/itens.php');
}else{
    $_SESSION['cadastro_item_erro'] = "Erro cadastro não realizado!";
    header('location: ../Admin/itens.php');
}
}
?>