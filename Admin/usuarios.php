<?php
include_once __DIR__. '/../Templet/header.php';
?>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Usuários</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                             <button class="btn btn-success" data-toggle="modal" data-target="#novoItem"><i class="fa fa-plus"></i> Novo Usuário</button>
                                                 <!-- Modal -->
                                                    <div class="modal fade" id="novoItem" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document" id="modal-produto-caixa">
                                                        <div class="modal-content ">
                                                    <div class="modal-header" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Novo Usuário</h4>
                                                  </div>
                                                 <div class="modal-body">
                                                <div class="table-responsive">
                                                    <form action="../Controller/salvarUser.php" method="post">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-4">
                                                            <label>Nome de Usuário: *</label>
                                                            <input type="text" class="form-control" name="nomeUser" required>
                                                            </div>
                                                               <div class="form-group col-md-4">
                                                            <label>cpf: *</label>
                                                            <input type="text" class="form-control" name="cpfUser" maxlength="11" required>
                                                        </div>
                                                            <div class="form-group col-md-4">
                                                            <label>E-mail: *</label>
                                                            <input type="email" class="form-control" name="emailUser" required>
                                                        </div>
                                                        <div class="form-group col-md-12">
                                                            <label>Senha: *</label>
                                                            <input type="password" class="form-control" name="senhaUser" required>
                                                        </div>
                                
                                                            <?php
                                                        date_default_timezone_set('America/Sao_Paulo');
                                                            $dataUser = date('d-m-Y H:i:s');
                                                            ?>
                                                            <input type="hidden" class="form-control" name="dataUser" value="<?= $dataUser;?>">
                                                            <div class="form-group col-md-6">
                                                            <button class="btn btn-success"><i class="fa fa-save"></i> Salvar usuário</button>
                                                             <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-tabela"><i class="fa fa-remove" ></i> Fechar</button>
                                                            </div>
                                                        </form>
                                              
                                                                </div>
                                                                </div>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->

                                                     
                             <br> <br>
                              <?php if(isset($_SESSION['usuario_inicial_ok'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['usuario_inicial_ok'];?>
                                 </div>
                                <?php unset($_SESSION['usuario_inicial_ok']); } ?>

                                 <?php if(isset($_SESSION['usuario_inicial_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['usuario_inicial_erro'];?>
                                 </div>
                                <?php unset($_SESSION['usuario_inicial_erro']); } ?>

                                <?php if(isset($_SESSION['atualiza_usuario_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['atualiza_usuario_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_usuario_acerto']); } ?>

                                 <?php if(isset($_SESSION['atualiza_usuario_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['atualiza_usuario_erro'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_usuario_erro']); } ?>

                                 <?php if(isset($_SESSION['deleta_usuario_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['deleta_usuario_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_usuario_acerto']); } ?>

                                 <?php if(isset($_SESSION['deleta_usuario_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['deleta_usuario_erro'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_usuario_erro']); } ?>
                           
                            <div class="panel panel-default">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de Usuário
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
                                                    <th>Cpf</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                              <?php 
                                              include_once __DIR__ . '/../Models/classUser.php';
                                              $user = new User();
                                              $users = $user->listaUser();
                                              foreach($users  as $user):
                                                ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $user['idUser'];?></td>
                                                    <td><?= $user['nomeUser'];?></td>
                                                    <td><?= $user['cpfUser'];?></td>
                                                     <td><?= $user['emailUser'];?></td>
                                                    <td  id="btn-tabela">
                                                       
                                                        <button class="btn btn-info"  data-toggle="modal" data-target="#editarUser<?= $user['idUser'];?>" ><i class="fa fa-folder-open" ></i> Editar </button>
                                                     <!-- Modal -->
                                                    <div class="modal fade" id="editarUser<?= $user['idUser'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document" id="modal-produto-caixa">
                                                        <div class="modal-content ">
                                                    <div class="modal-header text-left" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Editar dados do usuário</h4>
                                                  </div>
                                                 <div class="modal-body text-left">
                                                <div class="table-responsive">
                                                    <form action="../Controller/editarUser.php" method="post" id="input-editar-modal">
                                                        <input type="hidden" class="form-control" name="idUser" id="input-editar-modal" value="<?= $user['idUser'];?>">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-4">
                                                            <label>Nome de Usuário: </label>
                                                            <input type="text" class="form-control" name="nomeUser" id="input-editar-modal" value="<?= $user['nomeUser'];?>">
                                                            </div>
                                                               <div class="form-group col-md-4">
                                                            <label>cpf: </label>
                                                            <input type="text" class="form-control" name="cpfUser" maxlength="11" id="input-editar-modal"  value="<?= $user['cpfUser'];?>">
                                                        </div>
                                                            <div class="form-group col-md-4">
                                                            <label>E-mail: </label>
                                                            <input type="email" class="form-control" name="emailUser" id="input-editar-modal"  value="<?= $user['emailUser'];?>">
                                                        </div>
                                                        <div class="form-group col-md-12">
                                                            <label>Senha: *</label>
                                                            <input type="password" class="form-control" name="senhaUser" id="input-editar-modal" required>
                                                        </div>
                                                            <div class="form-group col-md-6">
                                                                <br>
                                                            <button class="btn btn-success"><i class="fa fa-save"></i> Salvar Alterações</button>
                                                             <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-tabela"><i class="fa fa-remove" ></i> Fechar</button>
                                                            </div>
                                                        </form>
                                              
                                                                </div>
                                                                </div>
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
                                                        <button class="btn btn-danger" data-toggle="modal" data-target="#excluirItem"><i class="fa fa-folder-open" ></i> Excluir </button>
                                                         <!-- Modal -->
                                                    <div class="modal fade" id="excluirItem" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                   <a href="../Controller/excluirUser.php?idUser=<?= $user['idUser'];?>">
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