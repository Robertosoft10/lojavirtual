<?php
session_start();
$item = $_GET['idItem'];
include_once'../Private/conexao.php';

 $sql = "DELETE FROM tb_itensVendas WHERE item = :item";
$delete = $conexao->prepare($sql);
$delete->bindParam("item", $item);
$delete->execute();

include_once '../Models/classItem.php';
if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['idItem'])){
$idItem = $_GET['idItem'];
$item = new Item();
  if($item->deletaItem($idItem)){
        $_SESSION['deleta_item_acerto'] = "Registro deletado com sucesso!";
    header('location: ../admin/itens.php');
}else{
    $_SESSION['deleta_item_erro'] = "Falha! Registro não deletado!";
    header('location: ../admin/itens.php');
}
}
  ?>