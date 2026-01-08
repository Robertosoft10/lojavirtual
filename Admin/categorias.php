<?php
include_once __DIR__. '/../Templet/header.php';
?>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Categorais</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                             <button class="btn btn-success" data-toggle="modal" data-target="#novaCategoria"><i class="fa fa-plus"></i> Nova Categoria</button>
                              <!-- Modal -->
                                                    <div class="modal fade" id="novaCategoria" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document" id="modal-produto-caixa">
                                                        <div class="modal-content ">
                                                    <div class="modal-header" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Nova Categoria</h4>
                                                  </div>
                                                 <div class="modal-body">
                                                <div class="table-responsive">
                                                    <form action="../Controller/salvarCategoria.php" method="post">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                            <label>Categoria: *</label>
                                                            <input type="text" class="form-control" name="categoria" required>
                                                            </div>
                                                            <?php
                                                        date_default_timezone_set('America/Sao_Paulo');
                                                            $dataCategoria = date('d-m-Y H:i:s');
                                                            ?>
                                                            <input type="hidden" class="form-control" name="dataCategoria" value="<?= $dataCategoria;?>">
                                                            <div class="form-group col-md-4">
                                                            <button class="btn btn-success"><i class="fa fa-save"></i> Salvar Categoria</button>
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
                            <?php if(isset($_SESSION['cadastro_categoria_ok'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['cadastro_categoria_ok'];?>
                                 </div>
                                <?php unset($_SESSION['cadastro_categoria_ok']); } ?>

                                 <?php if(isset($_SESSION['cadastro_categoria_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['cadastro_categoria_erro'];?>
                                 </div>
                                <?php unset($_SESSION['cadastro_categoria_erro']); } ?>

                                 <?php if(isset($_SESSION['atualiza_categoria_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['atualiza_categoria_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_categoria_acerto']); } ?>

                                 <?php if(isset($_SESSION['atualiza_categoria_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['atualiza_categoria_erro'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_categoria_erro']); } ?>

                                  <?php if(isset($_SESSION['deleta_categoria_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['deleta_categoria_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_categoria_acerto']); } ?>

                                <?php if(isset($_SESSION['deleta_categoria_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['deleta_categoria_erro'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_categoria_erro']); } ?>

                            <div class="panel panel-default">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de Categorias
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Categoria</th>
                                                    <th>Data</th>
                                                     <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                               <?php 
                                              include_once __DIR__ . '/../Models/classCategoria.php';
                                              $categoria = new Categoria();
                                              $categorias = $categoria->listaCategorias();
                                              foreach($categorias  as $categoria):
                                                ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $categoria['idCategoria'];?></td>
                                                    <td><?= $categoria['categoria'];?></td>
                                                    <td><?= $categoria['dataCategoria'];?></td>
                                                    <td  id="btn-tabela">
                                                        <button class="btn btn-info" data-toggle="modal" data-target="#editarCategoria<?= $categoria['idCategoria'];?>" ><i class="fa fa-folder-open" ></i> Editar </button>
                                                          <!-- Modal -->
                                                    <div class="modal fade" id="editarCategoria<?= $categoria['idCategoria'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document" id="modal-produto-caixa">
                                                        <div class="modal-content ">
                                                    <div class="modal-header text-left" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Editar dados do categoria</h4>
                                                  </div>
                                                 <div class="modal-body text-left">
                                                <div class="table-responsive">
                                                    <form action="../Controller/editarCategoria.php" method="post" id="input-editar-modal">
                                                        <input type="hidden" class="form-control" name="idCategoria" id="input-editar-modal" value="<?= $categoria['idCategoria'];?>">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                            <label>Categoria: </label>
                                                            <input type="text" class="form-control" name="categoria" id="input-editar-modal" value="<?= $categoria['categoria'];?>">
                                                            </div>
                                                            <div class="form-group col-md-12">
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

                                                        <button class="btn btn-danger" data-toggle="modal" data-target="#excluirCategoria<?= $categoria['idCategoria'];?>"><i class="fa fa-folder-open" ></i> Excluir </button>


                                                          <!-- Modal -->
                                                    <div class="modal fade" id="excluirCategoria<?= $categoria['idCategoria'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                   <a href="../Controller/excluirCategoria.php?idCategoria=<?= $categoria['idCategoria'];?>">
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