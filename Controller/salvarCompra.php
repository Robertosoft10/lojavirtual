<?php 
session_start();
include_once '../Private/conexao.php';

$formaPagamento = $_POST['formaPagamento'];
$cpfCliente = $_POST['cpfCliente'];
$numeroCartao = $_POST['numeroCartao'];
$parcelas = $_POST['parcelas'];
$senhaCartao = $_POST['senhaCartao'];
$valorCompra = $_POST['valorCompra'];
$cliente = $_POST['cliente'];
$endereco = $_POST['endereco'];
$cepcidade = $_POST['cepcidade'];
$dataCompra = $_POST['dataCompra'];

$sql = "INSERT INTO tb_vendas (formaPagamento, cpfCliente, numeroCartao, parcelas, senhaCartao, valorCompra, cliente, endereco,
cepcidade, dataCompra)VALUES(:formaPagamento, :cpfCliente, :numeroCartao, :parcelas, :senhaCartao, :valorCompra, :cliente, :endereco, :cepcidade, :dataCompra)";
$salvar = $conexao->prepare($sql);
$salvar->bindParam("formaPagamento", $formaPagamento);
$salvar->bindParam("cpfCliente", $cpfCliente);
$salvar->bindParam("numeroCartao", $numeroCartao);
$salvar->bindParam("parcelas", $parcelas);
$salvar->bindParam("senhaCartao", $senhaCartao);
$salvar->bindParam("valorCompra", $valorCompra);
$salvar->bindParam("cliente", $cliente);
$salvar->bindParam("endereco", $endereco);
$salvar->bindParam("cepcidade", $cepcidade);
$salvar->bindParam("dataCompra", $dataCompra);
$salvar->execute();
$idVenda = $conexao->lastInsertId();

 foreach ($_SESSION['carrinho'] as $idItem => $quantia) {
$sql = "SELECT * FROM tb_itens WHERE idItem = '$idItem'";
$busca = $conexao->query($sql);
$dado = $busca->fetch(PDO::FETCH_OBJ);
$sub_total = $dado->valorItem * $quantia;
$item = $idItem;
$venda = $idVenda;

 $sql = "INSERT INTO tb_itensVendas (item, quantia, sub_total, venda)VALUES(:item, :quantia, :sub_total, :venda)";
$salvar_pedido = $conexao->prepare($sql);
$salvar_pedido->bindParam(":item", $item);
$salvar_pedido->bindParam(":quantia", $quantia);
$salvar_pedido->bindParam(":sub_total", $sub_total);
$salvar_pedido->bindParam(":venda", $venda);
$salvar_pedido->execute();
$_SESSION['compra_ok'] = "Compra finalizada com sucesso!";
header('location: /../lojavirtual/index.php');
}
?>
