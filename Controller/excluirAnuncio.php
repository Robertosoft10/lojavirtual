<?php
session_start();
include_once '../Private/conexao.php';
$idAnuncio = $_GET['idAnuncio'];
$imagemSite = $_FILES['imagemSite'];

$sql = "SELECT * FROM tb_anuncios WHERE idAnuncio='$idAnuncio'";
$consulta = $conexao->query($sql);
while($resultado = $consulta->fetch(PDO::FETCH_ASSOC)){
	$arquivo = $resultado['imagemSite'];
}
unlink("../Imagens/anuncios/$arquivo");

$sql = "SELECT * FROM tb_anuncios WHERE idAnuncio = '$idAnuncio'";
$consult = $conexao->query($sql);
while($result = $consult->fetch(PDO::FETCH_ASSOC)){
	$arquivo_db = $result['imagemSite'];
}

include_once '../Models/classAnuncios.php';
unlink("../Imagens/anuncios/$arquivo_db");
	if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['idAnuncio'])){
$anuncio = new Anuncio();
  if($anuncio->deletaAnuncio($idAnuncio)){
  	$idAnuncio = $_GET['idAnuncio'];
 $_SESSION['deleta_anuncios_acerto'] = "Registro deletado com sucesso!";
    header('location: ../Admin/anuncios.php');
}else{
    $_SESSION['deleta_anuncios_erro'] = "Falha! Registro não deletado!";
    header('location: ../Admin/anuncios.php');
}
}
?>