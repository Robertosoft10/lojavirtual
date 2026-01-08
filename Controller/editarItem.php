<?php
session_start();
include_once __DIR__. '/../Models/classItem.php';

if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idItem'])){
    $item = new Item();
    $atualiza = $item->atualizaItem($_POST['idItem'], $_POST['nomeItem'], $_POST['precoItem'], $_POST['valorItem'], $_POST['quantidade'], $_POST['genero'], $_POST['categoriaItem'], $_POST['descricao']);
    if($atualiza == true){
        $_SESSION['atualiza_item_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../Admin/itens.php');
}else{
    $_SESSION['atualiza_item_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../Admin/itens.php');
}
}
?>