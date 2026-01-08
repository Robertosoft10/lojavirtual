<?php
include_once __DIR__. '/../Templet/header.php';
?>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Clientes</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>

                    <div class="row">
                        <div class="col-lg-12">                
                             <br> <br>
                                 <?php if(isset($_SESSION['deleta_usuario_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['deleta_usuario_erro'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_usuario_erro']); } ?>
                           
                            <div class="panel panel-default">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de Clientes
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Cliente</th>
                                                    <th>E-mail</th>
                                                    <th>Cadastro</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                              <?php 
                                              include_once __DIR__ . '/../Models/classClientes.php';
                                              $cliente = new Cliente();
                                              $clientes = $cliente->listaClientes();
                                              foreach($clientes  as $cliente):
                                                ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $cliente['idCliente'];?></td>
                                                    <td><?= $cliente['clienteNome'];?></td>
                                                    <td><?= $cliente['clienteEmail'];?></td>
                                                     <td><?= $cliente['dataCliente'];?></td>
                                                    <td  id="btn-tabela">
                                                        <a href="vendasCliente.php?idCliente<?= $cliente['idCliente'];?>">
                                                        <button class="btn btn-info"><i class="fa fa-shopping-cart" ></i> Compras </button></a>
                                                   
                                                        <button class="btn btn-danger" data-toggle="modal" data-target="#excluirICliente<?= $cliente['idCliente'];?>"><i class="fa fa-folder-open" ></i> Excluir </button>
                                                         <!-- Modal -->
                                                    <div class="modal fade" id="excluirICliente<?= $cliente['idCliente'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                   <a href="../Controller/excluirCliente.php?idCliente=<?= $cliente['idCliente'];?>">
                                                                    <button type="button" class="btn btn-primary"  id="btn-modal-delete"> <i class="fa  fa-thumbs-up" ></i> Sim</button></a>
                                                                    <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-delete"><i class="fa fa-remove" ></i> Não</button>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
                                                        
                                                    </td>
                                                   
                                           </tr>
                                           <?php endforeach; ?>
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