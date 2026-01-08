<?php
session_start();
  if(isset($_GET['idVenda'])){

    include_once '../Private/conexao.php';

    $venda = $_GET['idVenda'];
    $sql = "DELETE FROM tb_itensVendas WHERE venda = '$venda'";
    $delete = $conexao->prepare($sql);
    $delete->execute();

    if($delete == true){
        
    $idVenda = $_GET['idVenda'];
    $sql = "DELETE FROM tb_vendas WHERE idVenda = '$idVenda'";
    $delete_venda = $conexao->prepare($sql);
    $delete_venda->execute();

      $_SESSION['delete_venda_acerto'] = "Registro deletado com sucesso!";
    header('location: ../Admin/vendas.php');
    }else{
      $_SESSION['delete_venda_erro'] = "Falha! Registro não deletado!";
    header('location: ../Admin/vendas.php');
    }
  }
  ?>