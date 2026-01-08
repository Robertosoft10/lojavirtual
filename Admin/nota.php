
<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">
        <title>Loja Virtual</title>
        <link href="../Components/style-cupom.css" rel="stylesheet" type="text/css">
    </head>

 <?php
   include_once '../Private/conexao.php';
   $idVenda = $_GET['idVenda'];
  $sql = "SELECT * FROM tb_vendas V INNER JOIN tb_clientes C ON V.cliente = C.idCliente WHERE idVenda = '$idVenda'";
   $lista = $conexao->query($sql);
   $dado = $lista->fetch(PDO::FETCH_ASSOC);
  ?>
<table class="printer-ticket" id="nota-geral">
 	<thead>
		<tr>
			<th class="title" colspan="3">Loja Virtual</th>
		</tr>
		<tr>
			<th colspan="3" > 
				<?php
       date_default_timezone_set('America/Sao_Paulo');
       $data = date('d-m-Y H:i:s');
       echo $data;
       ?></th>
		</tr>
		<tr>
			<th colspan="3">
			Cliente<br>
			<?= $dado['clienteNome'];?><br>
			<?php
			 $cpf = $dado['cpfCliente'];
       $um     = substr($cpf, 0, 3);
       $dois   = substr($cpf, 3, 3);
       $tres   = substr($cpf, 6, 3);
       $quatro = substr($cpf, 9, 2);
       $listar_cpf = "$um.$dois.$tres-$quatro";
       $listar_cpf = "$um.$dois.$tres-$quatro";
			echo $um.'.xxx.xxx-'.$quatro.'<br>';
			?>
			</th>
		</tr>
		<tr>
			<th class="ttu" colspan="3">
				<b>Nota de Compra</b><br>
				<b>Nº <?= $dado['idVenda'];?></b><br>
				Data <?= $dado['dataCompra'];?><br>
			</th>
		</tr>
	</thead>
	<tbody>
 <?php
 include_once '../Private/conexao.php';
  $sql = "SELECT * FROM tb_itensVendas IV INNER JOIN tb_vendas V ON IV.venda = V.idVenda INNER JOIN tb_itens I ON IV.item = I.idItem  WHERE idVenda = '$idVenda'";
  $lista = $conexao->query($sql);
  foreach($lista as $dados):
  	?>
		<tr class="top">
			<td colspan="3"><?= $dados['nomeItem'];?></td>
		</tr>
		<tr>
			<td>R$ <?= number_format($dados['valorItem'], 2, ',', '.');?></td>
			<td><?= $dados['quantia'];?></td>
			<td>R$ <?= number_format($dados['sub_total'], 2, ',', '.');?></td>
		</tr>
		 <?php endforeach ; ?>
	</tbody>
	<tfoot>
		<tr class="sup ttu p--0">
			<td colspan="3">
				<b>Totais</b>
			</td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Sub-total</td>
			<td align="right">R$ <?= number_format($dado['valorCompra'], 2, ',', '.');?></td>
		</tr>
		<tr class="ttu">
			<td colspan="2"><b>Total a Pagar</b></td>
			<td align="right"><b>R$ <?= number_format($dado['valorCompra'], 2, ',', '.');?></b></td>
		</tr>
		<tr class="sup ttu p--0">
			<td colspan="3">
				<b>Pagamentos</b>
			</td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Pagt</td>
			<td align="right"><?= $dado['formaPagamento'];?></td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Nº Cartão</td>
			<?php $ultimos_digitos = substr($dado['numeroCartao'], -3);?>
			<td align="right">xxx xxx xxxx <?= $ultimos_digitos;?></td>
		</tr>
			<tr class="ttu">
			<td colspan="2">Parcelas</td>
			<td align="right"><?= $dado['parcelas'];?></td>
		</tr>
			<tr class="ttu">
			<td colspan="2">Valor / Parcela</td>
			<?php  $valor_parcela = $dado['valorCompra'] / $dado['parcelas'];?>
			<td align="right">R$ <?= number_format($valor_parcela, 2, ',', '.');?></td>
		</tr>
		<tr class="ttu">
			<td colspan="2">Endereço</td>
			<td align="right"><?= $dado['endereco'];?></td>
		</tr>
			<tr class="ttu">
			<td colspan="2">Cep / Cidade </td>
			<td align="right"><?= $dado['cepcidade'];?></td>
		</tr>
		<tr class="sup">
			<td colspan="3" align="center">
				<button id="btn-nota"  onclick=javascript:window.print()>Imprimir</button>
			</td>
		</tr>
	</tfoot>
</table>