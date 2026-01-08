<?php
include_once __DIR__. '/../Templet/header.php';
?>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Anúncios</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                             <button class="btn btn-success" data-toggle="modal" data-target="#novoAnuncio"><i class="fa fa-plus"></i> Novo Anúncio</button>
                                                 <!-- Modal -->
                                                    <div class="modal fade" id="novoAnuncio" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document" id="modal-produto-caixa">
                                                        <div class="modal-content ">
                                                    <div class="modal-header" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Novo Anúncio</h4>
                                                  </div>
                                                 <div class="modal-body">
                                                <div class="table-responsive">
                                                    <form action="../Controller/salvarAnuncio.php" method="post" enctype="multipart/form-data">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                            <label>Mensagem: *</label>
                                                            <input type="text" class="form-control" name="mensagem">
                                                            </div>
                                                            <div class="form-group col-md-12">
                                                            <label>Anúncio: *</label>
                                                            <input type="text" class="form-control" name="anuncio" >
                                                        </div>
                                                       
                                                             <div class="form-group col-md-6">
                                                            <label>Imagem do site: *</label>
                                                            <input type="file" class="form-control" name="imagemSite">
                                                            </div>
                                                             <div class="form-group col-md-6">
                                                            <label>Desconto: *</label>
                                                            <input type="text" class="form-control" name="desconto" pattern="^\d+(\.\d{1,2})?$" placeholder="Ex: 2.30">
                                                            </div>
                                                            <?php
                                                        date_default_timezone_set('America/Sao_Paulo');
                                                            $dataAnuncio = date('d-m-Y H:i:s');
                                                            ?>
                                                            <input type="hidden" class="form-control" name="dataAnuncio" value="<?= $dataAnuncio;?>">
                                                            <div class="form-group col-md-6">
                                                            <button class="btn btn-success"><i class="fa fa-save"></i> Salvar Anúncio</button>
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
                              <?php if(isset($_SESSION['cadastro_anincio_ok'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['cadastro_anincio_ok'];?>
                                 </div>
                                <?php unset($_SESSION['cadastro_anincio_ok']); } ?>

                                 <?php if(isset($_SESSION['cadastro_anincio_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['cadastro_anincio_erro'];?>
                                 </div>
                                <?php unset($_SESSION['cadastro_anincio_erro']); } ?>

                                  <?php if(isset($_SESSION['atualiza_foto_anuncioacerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['atualiza_foto_anuncioacerto'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_foto_anuncioacerto']); } ?>

                                  <?php if(isset($_SESSION['atualiza_foto_anuncio_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['atualiza_foto_anuncio_erro'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_foto_anuncio_erro']); } ?>

                                 <?php if(isset($_SESSION['atualiza_anuncio_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['atualiza_anuncio_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_anuncio_acerto']); } ?>

                                 <?php if(isset($_SESSION['atualiza_anuncio_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['atualiza_anuncio_erro'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_anuncio_erro']); } ?>

                                  <?php if(isset($_SESSION['deleta_anuncios_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['deleta_anuncios_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_anuncios_acerto']); } ?>

                                 <?php if(isset($_SESSION['deleta_anuncios_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['deleta_anuncios_erro'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_anuncios_erro']); } ?>
                           
                            <div class="panel panel-default">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de Anúncios
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Mensagem</th>
                                                    <th>Anúncio</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                              
                                                <?php 
                                              include_once __DIR__ . '/../Models/classAnuncios.php';
                                              $anuncio = new Anuncio();
                                              $anuncios = $anuncio->listaAnuncios();
                                              foreach($anuncios  as $anuncio):
                                                ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $anuncio['idAnuncio'];?></td>
                                                    <td><?= $anuncio['mensagem'];?></td>
                                                    <td><?= $anuncio['anuncio'];?></td>
                                                    <td  id="btn-tabela">
                                                        <button class="btn btn-primary"  data-toggle="modal" data-target="#detalheItem<?= $anuncio['idAnuncio'];?>" ><i class="fa fa-folder-open" ></i> Detalhe </button>
                                                          <!-- Modal -->
                                                    <div class="modal fade" id="detalheItem<?= $anuncio['idAnuncio'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document">
                                                        <div class="modal-content ">
                                                    <div class="modal-header text-left" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Detalhes do  Anúncio</h4>
                                                  </div>
                                                 <div class="modal-body text-left">
                                                <div class="table-responsive">
                                                 <?php 
                                                echo 'Id: '.$anuncio['idAnuncio'].'<br>';
                                                echo 'Mensagem: '.$anuncio['anuncio'].'<br>';
                                                echo 'Anúncio: '.$anuncio['mensagem'].'<br>';
                                                echo 'Desconto: '. $anuncio['desconto'].'<br>';
                                                echo 'Cadastro: '.$anuncio['dataAnuncio'].'<br>';
                                                echo '<img src="../Imagens/anuncios/'.$anuncio['imagemSite'].'" id="imagenItem">'
                                                ?>
                                                       </div>
                                                        <br>
                                                        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#editarFoto<?= $anuncio['idAnuncio'];?>"  id="btn-modal-tabela"><i class="fa fa-edit" ></i> Editar Foto</button>
                                                     <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-tabela"><i class="fa fa-remove" ></i> Fechar</button>
                                                       </div>
                                                   </div>
                                                <!-- /.modal-content -->
                                                </div>
                                             <!-- /.modal-dialog -->
                                           </div>
                                         <!-- /.modal -->
                                         <!-- Modal -->
                                                    <div class="modal fade" id="editarFoto<?= $anuncio['idAnuncio'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document">
                                                        <div class="modal-content ">
                                                    <div class="modal-header text-left" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Editar foto</h4>
                                                  </div>
                                                 <div class="modal-body text-left">
                                                <div class="table-responsive">
                                                    <form action="../Controller/editarFotoAnuncio.php" method="post" id="input-editar-modal" enctype="multipart/form-data">
                                                        <input type="hidden" class="form-control" name="idAnuncio" id="input-editar-modal" value="<?= $anuncio['idAnuncio'];?>">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                            <label>Foto do Item: </label>
                                                            <input type="file" class="form-control" name="imagemSite" required>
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
                                                        <button class="btn btn-info"  data-toggle="modal" data-target="#editarItem<?= $anuncio['idAnuncio'];?>" ><i class="fa fa-folder-open" ></i> Editar </button>
                                                        <!-- Modal -->
                                                    <div class="modal fade" id="editarItem<?= $anuncio['idAnuncio'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document" id="modal-produto-caixa">
                                                        <div class="modal-content ">
                                                    <div class="modal-header text-left" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Editar dados do anúncio</h4>
                                                  </div>
                                                 <div class="modal-body text-left">
                                                <div class="table-responsive">
                                                     <form action="../Controller/editarAnuncio.php" method="post" enctype="multipart/form-data" id="input-editar-modal">
                                                         <input type="hidden" class="form-control" name="idAnuncio" value="<?= $anuncio['idAnuncio'];?>">
                                                         <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                            <label>Mensagem: </label>
                                                            <input type="text" class="form-control" name="mensagem" id="input-editar-modal"value="<?= $anuncio['mensagem'];?>">
                                                            </div>
                                                            <div class="form-group col-md-12">
                                                            <label>Anúncio: </label>
                                                            <input type="text" class="form-control" name="anuncio" id="input-editar-modal"value="<?= $anuncio['anuncio'];?>">
                                                        </div>
                                                             <div class="form-group col-md-12">
                                                            <label>Desconto: </label>
                                                            <input type="text" class="form-control" name="desconto" pattern="^\d+(\.\d{1,2})?$" placeholder="Ex: 2.30" id="input-editar-modal" value="<?= $anuncio['desconto'];?>">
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
                                                                   <a href="../Controller/excluirAnuncio.php?idAnuncio=<?= $anuncio['idAnuncio'];?>">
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
                                                     <?php endforeach; ?>
                                                   
                                           </tr>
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