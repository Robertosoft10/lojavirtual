<?php
session_start();
include_once '../Private/conexao.php';

$idItem = $_POST['idItem'];
$fotoItem = $_FILES['fotoItem'];

$sql = "SELECT * FROM tb_itens WHERE idItem='$idItem'";
$consulta = $conexao->query($sql);
while($resultado = $consulta->fetch(PDO::FETCH_ASSOC)){
	$arquivo = $resultado['fotoItem'];
}
unlink("../Imagens/itens/$arquivo");


$sql = "SELECT * FROM tb_itens WHERE idItem = '$idItem'";
$consult = $conexao->query($sql);
while($result = $consult->fetch(PDO::FETCH_ASSOC)){
	$arquivo_db = $result['fotoItem'];
}
include_once '../Models/classItem.php';
unlink("../Imagens/itens/$arquivo_db");

	if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idItem'])){
	$item = new Item();
	if($item->atualizaFotoItem($_POST['idItem'], $_FILES['fotoItem'])){
        $_SESSION['atualiza_foto_item_acerto'] = "Dados atualizados com sucesso!";
    header('location: ../Admin/itens.php');
}else{
    $_SESSION['atualiza_foto_item_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../Admin/itens.php');
}
}
?>
