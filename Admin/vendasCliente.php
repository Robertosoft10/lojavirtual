<?php
include_once __DIR__. '/../Templet/header.php';
?>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Venda</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>

                    <div class="row">
                        <div class="col-lg-12">                
                             <br> <br>
                           
                            <div class="panel panel-default">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    <strong>Detalhe da Compra </strong><br>
                                     <?php
                                    include_once '../Private/conexao.php';
                                    $idVenda = $_GET['idVenda'];
                                    $sql = "SELECT * FROM tb_vendas V INNER JOIN tb_clientes C ON V.cliente = C.idCliente WHERE idVenda = '$idVenda'";
                                    $lista = $conexao->query($sql);
                                    $dado = $lista->fetch(PDO::FETCH_ASSOC);
                                    echo 'Nº da Compra: '.$dado['idVenda'].'<br>';
                                    echo 'Cliente: '.$dado['clienteNome'].'<br>';
                                    $cpf = $dado['cpfCliente'];
                                     $um     = substr($cpf, 0, 3);
                                     $dois   = substr($cpf, 3, 3);
                                     $tres   = substr($cpf, 6, 3);
                                     $quatro = substr($cpf, 9, 2);
                                     $listar_cpf = "$um.$dois.$tres-$quatro";
                                     $listar_cpf = "$um.$dois.$tres-$quatro";
                                    echo 'Cpf do Cliente: '.$um.'.xxx.xxx-'.$quatro.'<br>';
                                    echo 'Valor da Compra: R$ '.number_format($dado['valorCompra'], 2, ',', '.').'<br>';
                                    echo 'Forma Pagt: '.$dado['formaPagamento'].'<br>';
                                    $ultimos_digitos = substr($dado['numeroCartao'], -3);
                                    echo 'Número do Cartão: xxx xxx xxxx  '.$ultimos_digitos.'<br>';
                                    echo 'Núm. Parcelas: '.$dado['parcelas'].'<br>';
                                    $valor_parcela = $dado['valorCompra'] / $dado['parcelas'];
                                    echo 'Valor da Parcela: R$ '.number_format($valor_parcela, 2, ',', '.').'<br>';
                                    echo 'Data da Compra: '.$dado['dataCompra'].'<br>';
                                    echo 'Endereço: '.$dado['endereco'].'<br>';
                                    echo 'Cep / Cidade: '.$dado['cepcidade'].'<br>';
                                    ?>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>Id</th>
                                                    <th>Item</th>
                                                    <th>Preço</th>
                                                    <th>Quant.</th>
                                                    <th>Sub-Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include_once '../Private/conexao.php';
                                                $sql = "SELECT * FROM tb_itensVendas IV INNER JOIN tb_vendas V ON IV.venda = V.idVenda INNER JOIN tb_itens I ON IV.item = I.idItem  WHERE idVenda = '$idVenda'";
                                                $lista = $conexao->query($sql);
                                                foreach($lista as $dados):?>
                                                <tr class="odd gradeX">
                                                    <td><?= $dados['idItem'];?></td>
                                                    <td><?= $dados['nomeItem'];?></td>
                                                    <td>R$ <?= number_format($dados['valorItem'], 2, ',', '.');?></td>
                                                    <td><?= $dados['quantia'];?></td>
                                                     <td>R$ <?= number_format($dados['sub_total'], 2, ',', '.');?></td>
                                           </tr>
                                       <?php endforeach ; ?>
                                           </tbody>
                                        </table>
                                    </div>
                                    <a href="nota.php?idVenda=<?= $dado['idVenda'];?>" target="_blank" class="btn btn-primary"><i class="fa fa-print"></i> Imprimir</a>
                                    <button class="btn btn-danger" data-toggle="modal" data-target="#excluirVenda<?= $dado['idVenda'];?>"><i class="fa fa-folder-open" ></i> Excluir </button>
                                                         <!-- Modal -->
                                                    <div class="modal fade" id="excluirVenda<?= $dado['idVenda'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                   <a href="../Controller/excluirVenda.php?idVenda=<?= $dado['idVenda'];?>">
                                                                    <button type="button" class="btn btn-primary"  id="btn-modal-delete"> <i class="fa  fa-thumbs-up" ></i> Sim</button></a>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-delete"><i class="fa fa-remove" ></i> Não</button>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
                                </div>
                                <!-- /.panel-body -->
                            </div>
                            <!-- /.panel -->
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>
                    
                    </div>
                    <!-- /.row -->
<?php
include_once __DIR__. '/../Templet/footer.php';
?>