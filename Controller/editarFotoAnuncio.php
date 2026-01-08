<?php
session_start();
include_once '../Private/conexao.php';

$idAnuncio = $_POST['idAnuncio'];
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

	if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['idAnuncio'])){
	$anuncio = new Anuncio();
	if($anuncio->atualizaFotoAnuncio($_POST['idAnuncio'], $_FILES['imagemSite'])){
        $_SESSION['atualiza_foto_anuncioacerto'] = "Dados atualizados com sucesso!";
    header('location: ../Admin/anuncios.php');
}else{
    $_SESSION['atualiza_foto_anuncio_erro'] = "Falha! Dados não atuazlizados!";
    header('location: ../Admin/anuncios.php');
}
}
?>
