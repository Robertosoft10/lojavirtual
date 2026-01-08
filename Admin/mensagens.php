<?php
include_once __DIR__. '/../Templet/header.php';
?>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Mensagens</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                                               
                             <br> <br>
                              <?php if(isset($_SESSION['deleta_mensagem_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['deleta_mensagem_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_mensagem_acerto']); } ?>

                                 <?php if(isset($_SESSION['deleta_mensagem_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['deleta_mensagem_erro'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_mensagem_erro']); } ?>

                            <div class="panel panel-default">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de Mensagens
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Usuário</th>
                                                    <th>E-mail</th>
                                                    <th>Data</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                              <?php 
                                              include_once __DIR__ . '/../Models/classMensagem.php';
                                              $mensagem = new Mensagem();
                                              $mensagens = $mensagem->listaMensagens();
                                              foreach($mensagens  as $mensagem):
                                                ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $mensagem['idMensagem'];?></td>
                                                    <td><?= $mensagem['nomeUsuario'];?></td>
                                                    <td><?= $mensagem['emailUsuario'];?></td>
                                                     <td><?= $mensagem['dataMensagem'];?></td>
                                                    <td  id="btn-tabela">
                                                        <button class="btn btn-primary"  data-toggle="modal" data-target="#detalheIMensagem<?= $mensagem['idMensagem'];?>" ><i class="fa fa-folder-open" ></i> Detalhe </button>
                                                          <!-- Modal -->
                                                    <div class="modal fade" id="detalheIMensagem<?= $mensagem['idMensagem'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document">
                                                        <div class="modal-content ">
                                                    <div class="modal-header text-left" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Detalhes da Mensagem</h4>
                                                  </div>
                                                 <div class="modal-body text-left">
                                                <div class="table-responsive">
                                                 <?php 
                                                echo 'Id: '.$mensagem['idMensagem'].'<br>';
                                                echo 'Usuário: '.$mensagem['nomeUsuario'].'<br>';
                                                echo 'E-mail: '.$mensagem['emailUsuario'].'<br>';
                                                echo 'Mensagem: '. $mensagem['mensagemUsuario'].'<br>';
                                                echo 'Data: '.$mensagem['dataMensagem'].'<br>';
                                                ?>
                                                       </div>
                                                        <br>
                                                     <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-tabela"><i class="fa fa-remove" ></i> Fechar</button>
                                                       </div>
                                                   </div>
                                                <!-- /.modal-content -->
                                                </div>
                                             <!-- /.modal-dialog -->
                                           </div>
                                         <!-- /.modal -->
                                                        <button class="btn btn-danger" data-toggle="modal" data-target="#excluirMensagem<?= $mensagem['idMensagem'];?>"><i class="fa fa-folder-open" ></i> Excluir </button>
                                                         <!-- Modal -->
                                                    <div class="modal fade" id="excluirMensagem<?= $mensagem['idMensagem'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                   <a href="../Controller/excluirMensagem.php?idMensagem=<?= $mensagem['idMensagem'];?>">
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