<?php
include_once __DIR__. '/../Templet/header.php';
?>
            <div id="page-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-12">
                            <h3 class="page-header">Itens</h3>
                        </div>
                        <!-- /.col-lg-12 -->
                    </div>

                    <div class="row">
                        <div class="col-lg-12">
                             <button class="btn btn-success" data-toggle="modal" data-target="#novoItem"><i class="fa fa-plus"></i> Novo Item</button>
                                                 <!-- Modal -->
                                                    <div class="modal fade" id="novoItem" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document" id="modal-produto-caixa">
                                                        <div class="modal-content ">
                                                    <div class="modal-header" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Novo Item</h4>
                                                  </div>
                                                 <div class="modal-body">
                                                <div class="table-responsive">
                                                    <form action="../Controller/salvarItem.php" method="post" enctype="multipart/form-data">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-6">
                                                            <label>Nome do Item: *</label>
                                                            <input type="text" class="form-control" name="nomeItem">
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                            <label>Aquisição: *</label>
                                                            <input type="text" class="form-control" name="precoItem"  pattern="^\d+(\.\d{1,2})?$" placeholder="Ex: 2.30">
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label>Preço de Venda: *</label>
                                                            <input type="text" class="form-control" name="valorItem" pattern="^\d+(\.\d{1,2})?$" placeholder="Ex: 2.30">
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                            <label>Quantidade: *</label>
                                                            <input type="number" class="form-control" name="quantidade">
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                            <label>Genero: *</label>
                                                            <select  type="text" class="form-control" name="genero">
                                                            <option></option>
                                                            <option>Masculino</option>
                                                            <option>Feminino</option>
                                                            <option>Geral</option>
                                                            </select>
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                            <label>Categoria do Item: *</label>
                                                            <select  type="text" class="form-control" name="categoriaItem">
                                                            <option></option>
                                                            <?php 
                                                              include_once __DIR__ . '/../Models/classCategoria.php';
                                                              $categoria = new Categoria();
                                                              $categorias = $categoria->listaCategorias();
                                                              foreach($categorias  as $categoria):
                                                                ?>
                                                            <option><?= $categoria['categoria'];?></option>
                                                             <?php endforeach; ?>
                                                            </select>
                                                            </div>
                                                             <div class="form-group col-md-3">
                                                            <label>Foto do Item: *</label>
                                                            <input type="file" class="form-control" name="fotoItem">
                                                            </div>
                                                            <div class="form-group col-md-12">
                                                                <label>Descrição: *</label>
                                                            <textarea type="text" rows="5" class="form-control" name="descricao"></textarea>
                                                            </div>
                                                            <?php
                                                        date_default_timezone_set('America/Sao_Paulo');
                                                            $dataItem = date('d-m-Y H:i:s');
                                                            ?>
                                                            <input type="hidden" class="form-control" name="dataItem" value="<?= $dataItem;?>">
                                                            <div class="form-group col-md-4">
                                                            <button class="btn btn-success"><i class="fa fa-save"></i> Salvar Item</button>
                                                             <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-tabela"><i class="fa fa-remove" ></i> Fechar</button>
                                                            </div>
                                                        </form>
                                              
                                                                </div>
                                                               
                                                                </div>
                                                            </div>
                                                            <!-- /.modal-content -->
                                                        </div>
                                                        <!-- /.modal-dialog -->
                                                    </div>
                                                    <!-- /.modal -->
                             <br> <br>
                                   <?php if(isset($_SESSION['usuarioLogado'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['usuarioLogado'];?>
                                 </div>
                                <?php unset($_SESSION['usuarioLogado']); } ?>

                                 <?php if(isset($_SESSION['cadastro_item_ok'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['cadastro_item_ok'];?>
                                 </div>
                                <?php unset($_SESSION['cadastro_item_ok']); } ?>

                                <?php if(isset($_SESSION['cadastro_item_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['cadastro_item_erro'];?>
                                 </div>
                                <?php unset($_SESSION['cadastro_item_erro']); } ?>


                                <?php if(isset($_SESSION['atualiza_foto_item_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['atualiza_foto_item_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_foto_item_acerto']); } ?>

                                  <?php if(isset($_SESSION['atualiza_foto_item_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['atualiza_foto_item_erro'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_foto_item_erro']); } ?>

                                <?php if(isset($_SESSION['atualiza_item_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['atualiza_item_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_item_acerto']); } ?>

                                <?php if(isset($_SESSION['atualiza_item_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['atualiza_item_erro'];?>
                                 </div>
                                <?php unset($_SESSION['atualiza_item_erro']); } ?>

                                <?php if(isset($_SESSION['deleta_item_acerto'])){?>
                                <div class="alert alert-success" role="alert">
                                 <?= $_SESSION['deleta_item_acerto'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_item_acerto']); } ?>

                                <?php if(isset($_SESSION['deleta_item_erro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['deleta_item_erro'];?>
                                 </div>
                                <?php unset($_SESSION['deleta_item_erro']); } ?>

                           
                            <div class="panel panel-default">
                                <div class="panel-heading" id="barra-formulario-e-tabela">
                                    Lista de itens
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Item</th>
                                                    <th>Preço</th>
                                                    <th>Estoque</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                               <?php 
                                              include_once __DIR__ . '/../Models/classItem.php';
                                              $item = new Item();
                                              $itens = $item->listaItem();
                                              foreach($itens  as $item):
                                                ?>
                                                <tr class="odd gradeX">
                                                    <td><?= $item['idItem'];?></td>
                                                    <td><?= $item['nomeItem'];?></td>
                                                    <td><?= $item['valorItem'];?></td>
                                                    <td><?= $item['quantidade'];?></td>
                                                    <td  id="btn-tabela">
                                                        <button class="btn btn-primary"  data-toggle="modal" data-target="#detalheItem<?= $item['idItem'];?>" ><i class="fa fa-folder-open" ></i> Detalhe </button>
                                                          <!-- Modal -->
                                                    <div class="modal fade" id="detalheItem<?= $item['idItem'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document">
                                                        <div class="modal-content ">
                                                    <div class="modal-header text-left" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Detalhes do  Item</h4>
                                                  </div>
                                                 <div class="modal-body text-left">
                                                <div class="table-responsive">
                                                 <?php 
                                                echo 'Id: '.$item['idItem'].'<br>';
                                                echo 'Item: '.$item['nomeItem'].'<br>';
                                                echo 'Preço: '.$item['precoItem'].'<br>';
                                                echo 'Valor: '. $item['valorItem'].'<br>';
                                                echo 'Quantidade: '.$item['quantidade'].'<br>';
                                                echo 'Genero: '.$item['genero'].'<br>';
                                                echo 'Categoria: '.$item['categoriaItem'].'<br>';
                                                echo 'Descricao: '.$item['descricao'].'<br>';
                                                echo 'Cadastro: '.$item['dataItem'].'<br>';
                                                echo '<img src="../Imagens/itens/'.$item['fotoItem'].'" id="imagenItem">'
                                                ?>
                                                       </div>
                                                        <br>
                                                        <button type="button" class="btn btn-info" data-toggle="modal" data-target="#editarFoto<?= $item['idItem'];?>"  id="btn-modal-tabela"><i class="fa fa-edit" ></i> Editar Foto</button>
                                                     <button type="button" class="btn btn-danger" data-dismiss="modal" id="btn-modal-tabela"><i class="fa fa-remove" ></i> Fechar</button>
                                                       </div>
                                                   </div>
                                                <!-- /.modal-content -->
                                                </div>
                                             <!-- /.modal-dialog -->
                                           </div>
                                         <!-- /.modal -->
                                         <!-- Modal -->
                                                    <div class="modal fade" id="editarFoto<?= $item['idItem'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document">
                                                        <div class="modal-content ">
                                                    <div class="modal-header text-left" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Editar foto</h4>
                                                  </div>
                                                 <div class="modal-body text-left">
                                                <div class="table-responsive">
                                                    <form action="../Controller/editarFotoItem.php" method="post" id="input-editar-modal" enctype="multipart/form-data">
                                                        <input type="hidden" class="form-control" name="idItem" id="input-editar-modal" value="<?= $item['idItem'];?>">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-12">
                                                            <label>Foto do Item: </label>
                                                            <input type="file" class="form-control" name="fotoItem" required>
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
                                                        <button class="btn btn-info"  data-toggle="modal" data-target="#editarItem<?= $item['idItem'];?>" ><i class="fa fa-folder-open" ></i> Editar </button>
                                                        <!-- Modal -->
                                                    <div class="modal fade" id="editarItem<?= $item['idItem'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog " role="document" id="modal-produto-caixa">
                                                        <div class="modal-content ">
                                                    <div class="modal-header text-left" id="barra-modal">
                                                        
                                                   <h4 class="modal-title" id="myModalLabel">Editar dados do item</h4>
                                                  </div>
                                                 <div class="modal-body text-left">
                                                <div class="table-responsive">
                                                     <form action="../Controller/editarItem.php" method="post" enctype="multipart/form-data" id="input-editar-modal">
                                                         <input type="hidden" class="form-control" name="idItem" value="<?= $item['idItem'];?>">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-6">
                                                            <label>Nome do Item: </label>
                                                            <input type="text" class="form-control" name="nomeItem" value="<?= $item['nomeItem'];?>" id="input-editar-modal">
                                                            </div>
                                                            <div class="form-group col-md-3">
                                                            <label>Aquisição: </label>
                                                            <input type="text" class="form-control" name="precoItem"  pattern="^\d+(\.\d{1,2})?$" placeholder="Ex: 2.30"  value="<?= $item['precoItem'];?>" id="input-editar-modal">
                                                            </div>
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label>Preço de Venda: </label>
                                                            <input type="text" class="form-control" name="valorItem" pattern="^\d+(\.\d{1,2})?$" placeholder="Ex: 2.30"  value="<?= $item['valorItem'];?>" id="input-editar-modal">
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                            <label>Quantidade: </label>
                                                            <input type="number" class="form-control" name="quantidade"  value="<?= $item['quantidade'];?>" id="input-editar-modal">
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                            <label>Genero: </label>
                                                            <select  type="text" class="form-control" name="genero" id="input-editar-modal">
                                                            <option><?= $item['genero'];?></option>
                                                            <option>Masculino</option>
                                                            <option>Feminino</option>
                                                             <option>Geral</option>
                                                            </select>
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                            <label>Categoria do Item: </label>
                                                            <select  type="text" class="form-control" name="categoriaItem" id="input-editar-modal">
                                                            <option><?= $item['categoriaItem'];?></option>
                                                           <?php 
                                                              include_once __DIR__ . '/../Models/classCategoria.php';
                                                              $categoria = new Categoria();
                                                              $categorias = $categoria->listaCategorias();
                                                              foreach($categorias  as $categoria):
                                                                ?>
                                                            <option><?= $categoria['categoria'];?></option>
                                                             <?php endforeach; ?>
                                                            </select>
                                                            </div>
                                                            <div class="form-group col-md-12">
                                                                <label>Descrição: </label>
                                                            <textarea type="text" rows="5" class="form-control" name="descricao" id="input-editar-modal"><?= $item['descricao'];?></textarea>
                                                            </div>
                                                            <div class="form-group col-md-4">
                                                                <br>
                                                            <button class="btn btn-success"><i class="fa fa-save"></i> Salvar Item</button>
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
                                                        <button class="btn btn-danger" data-toggle="modal" data-target="#excluirItem<?= $item['idItem'];?>"><i class="fa fa-folder-open" ></i> Excluir </button>
                                                         <!-- Modal -->
                                                    <div class="modal fade" id="excluirItem<?= $item['idItem'];?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                        <div class="modal-dialog" role="document">
                                                            <div class="modal-content">
                                                                <div class="modal-body" id="texto-modal">
                                                                    <p>Ao excluir este registro ele não fará mais parte
                                                                    dos registro anteriores tais como:<br> Vendas e pedidos.</p>
                                                                   <h4>Deseja realmente excluir este registro ?</h4><br>
                                                                   <a href="../Controller/excluirItem.php?idItem=<?= $item['idItem'];?>">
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