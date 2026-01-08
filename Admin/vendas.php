<?php
include_once __DIR__. '/../Templet/header.php';
?>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Vendas</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>

                    <div class="row">
                        <div class="col-lg-12">                
                             <br> <br>
                                 <?php if(isset($_SESSION['delete_venda_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['delete_venda_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['delete_venda_acerto']); } ?>

                                 <?php if(isset($_SESSION['delete_venda_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['delete_venda_erro'];?>
                                 </div>
                                <?php unset($_SESSION['delete_venda_erro']); } ?>
                           
                            <div class="panel panel-default">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de Vendas
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Valor</th>
                                                    <th>Data</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include_once '../Private/conexao.php';
                                                $sql = "SELECT * FROM tb_vendas";
                                                $lista = $conexao->query($sql);
                                                foreach($lista as $dados):?>
                                                <tr class="odd gradeX">
                                                    <td><?= $dados['idVenda'];?></td>
                                                    <td>R$ <?= number_format($dados['valorCompra'], 2, ',', '.');?></td>
                                                    <td><?= $dados['dataCompra'];?></td>
                                                    <td  id="btn-tabela">
                                                        <a href="vendasCliente.php?idVenda=<?= $dados['idVenda'];?>">
                                                        <button class="btn btn-info"><i class="fa fa-folder-open" ></i> Detalhes </button></a>
                                                           <a href="nota.php?idVenda=<?= $dados['idVenda'];?>" target="_blank" class="btn btn-primary"><i class="fa fa-print"></i> Imprimir</a>
                                                    </td>
                                                   
                                           </tr>
                                       <?php endforeach ; ?>
                                           </tbody>
                                        </table>
                                    </div>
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