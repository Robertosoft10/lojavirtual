<?php 
session_start();
 include_once __DIR__. '/../Private/conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="description" content="Fashi Template">
    <meta name="keywords" content="Fashi, unica, creative, html">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Loja Virtual</title>
    <!-- Css Styles -->
    <link rel="stylesheet" href="../Components/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="../Components/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="../Components/css/themify-icons.css" type="text/css">
    <link rel="stylesheet" href="../Components/css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="../Components/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="../Components/css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="../Components/css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="../Components/css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="../Components/css/style.css" type="text/css">
    <link rel="stylesheet" href="../Components/style.css" type="text/css">
</head>
 <script>
      window.setTimeout(function() {
         $(".alert").fadeTo(500, 0).slideUp(500, function(){
             $(this).remove();
         });
     }, 6000);
    </script>
<body>
    <!-- Page Preloder -->
    <div id="preloder">
        <div class="loader"></div>
    </div>
   <!-- Header Section Begin -->
    <header class="header-section">
        <div class="header-top" id="nav-top">
            <div class="container">
                <div class="ht-left">
                    <div class="mail-service">
                        <i class=" fa fa-envelope" id="icon-topo"></i>
                    </div>
                    <div class="phone-service">
                        <i class=" fa fa-phone" id="icon-topo"></i>
            
                    </div>
                </div>
                <div class="ht-right">
                    <div class="link-login">
                           <?php if(isset($_SESSION['idCliente'])){?>
                      <small id="link-topo"> Olá: <?= $_SESSION['clienteNome'];?> </small>
                       <a id="link-topo" href="minhasCompras.php?idCliente=<?= $_SESSION['idCliente'];?>"><i class="fa fa-shopping-cart"></i> Minhas Compras</a>
                        <a id="link-topo" href="../Private/logout_site.php"><i class="fa fa-sign-out"></i> Sair</a>
                   <?php }else{?>
                       <a id="link-topo" href="login.php"><i class="fa fa-shopping-cart"></i> Minhas Compras</a>
                       <a id="link-topo" href="login.php"><i class="fa fa-sign-in"></i> Login</a>
                       <a id="link-topo" href="cadastro.php"><i class="fa fa-edit"></i> Cadastrar - se </a>
                  <?php  } ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="inner-header">
                <div class="row">
                    <div class="col-lg-2 col-md-2">
                        <div class="logo" id="logo-site">
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-7">
                    </div>
                    <div class="col-lg-3 text-right col-md-3" >
                        <ul class="nav-right">
                            <li class="heart-icon">
                                <a href="carrinho.php">
                                    <button class="btn btn-default-btn" id="btn-carrinho">
                                    <i class="fa fa-shopping-cart"></i> Carrinho de Compras</button>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
     <?php if(isset($_SESSION['cadastro_mensagem_ok'])){?>
            <div class="alert alert-success text-center" role="alert">
                <?= $_SESSION['cadastro_mensagem_ok'];?>
                </div>
            <?php unset($_SESSION['cadastro_mensagem_ok']); } ?>

              <?php if(isset($_SESSION['cadastro_mensagem_erro'])){?>
            <div class="alert alert-danger text-center" role="alert">
                <?= $_SESSION['cadastro_mensagem_erro'];?>
                </div>
            <?php unset($_SESSION['cadastro_mensagem_erro']); } ?>
        <div class="nav-item" id="barra-menu-links">
            <div class="container" id="barra-menu-links">
                <div class="nav-depart">
                    <div class="depart-btn" id="barra-menu-links">
                         <i class="fa fa-cubes"></i>
                        <span>Categorias</span>
                        <ul class="depart-hover" id="barra-menu-links">
                              <?php
                            $sql = "SELECT * FROM tb_categorias";
                            $lista = $conexao->query($sql);
                            foreach($lista as $dados):?>
                            <li id="barra-menu-links"><a href="itensCategoria.php?categoria=<?= $dados['categoria'];?>" id="barra-menu-links">* <?= $dados['categoria'];?></a></li>
                        <?php endforeach ; ?>
                        </ul>
                    </div>
                </div>
              
                    <nav class="nav-menu mobile-menu" id="barra-menu-links"> 
                    <ul>
                        <li><a href="/../lojavirtual/index.php">
                        <i class="fa fa-home"></i> Início</a></li>
                        <li><a href="itens.php">
                        <i class="fa fa-tags"></i> Itens</a></li>
                        <li><a href="contato.php">
                        <i class="fa fa-phone"></i> Fale Conosco</a></li>
                    </ul>
                </nav>
                <div id="mobile-menu-wrap"></div>
            </div>
        </div>
    </header>
  <!-- Register Section Begin -->
      <section class="contact-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-5">
                    <div class="contact-title">
                        <h4>Nosso Contato</h4>
                    </div>
                    <div class="contact-widget">
                        <div class="cw-item">
                            <div class="ci-icon">
                                <i class="ti-location-pin"></i>
                            </div>
                            <div class="ci-text">
                                <span>Endereço:</span>
                                <p>Rua da programação</p>
                            </div>
                        </div>
                        <div class="cw-item">
                            <div class="ci-icon">
                                <i class="ti-mobile"></i>
                            </div>
                            <div class="ci-text">
                                <span>Telefone:</span>
                                <p>99 9999-9999</p>
                            </div>
                        </div>
                        <div class="cw-item">
                            <div class="ci-icon">
                                <i class="ti-email"></i>
                            </div>
                            <div class="ci-text">
                                <span>E-mail:</span>
                                <p>lojavirtual@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 offset-lg-1">
                    <div class="contact-form">
                        <div class="leave-comment">
                            <h4>Fale Conosco</h4>
                            <p>Deixa sua mensagem ou comentário</p>
                            <form action="../Controller/salvarMensagem.php" method="post" class="comment-form">
                                <div class="row">
                                    <div class="col-lg-6">
                                        <input type="text" name="nomeUsuario" placeholder="Seu nome" required>
                                    </div>
                                    <div class="col-lg-6">
                                        <input type="email" name="emailUsuario" placeholder="Seu e-mail" required>
                                    </div>
                                    <div class="col-lg-12">
                                        <textarea  type="text" name="mensagemUsuario" placeholder="Sua mensagem" required></textarea>
                                         <?php
                                         date_default_timezone_set('America/Sao_Paulo');
                                            $dataMensagem = date('d-m-Y H:i:s');
                                            ?>
                                            <input type="hidden" class="form-control" name="dataMensagem" value="<?= $dataMensagem;?>">
                                        <button type="submit" class="site-btn"  id="btn-salvar-cadastro-user"><i class="fa fa-save"></i> Salvar Mensagem</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                        <hr>
                        
                    </div>
                </div>
            </div>
        </div>
          <div class="col-lg-12">
        <h4>Mensagens Postadas:</h4>
       
         <table class="table table-striped  table-hover">
                                           
         <?php 
        $por_pagina = 10;
        $pagina = isset($_GET['pagina']) ? (int) $_GET['pagina'] : 1;
        $pagina = $pagina < 1 ? 1 : $pagina;
        $offset = ($pagina - 1) * $por_pagina;
        $total = $conexao->query("SELECT COUNT(*) FROM tb_mensagens")->fetchColumn();
        $total_paginas = ceil($total / $por_pagina);
        $lista = $conexao->prepare("
        SELECT * FROM tb_mensagens LIMIT :limit OFFSET :offset");

        $lista->bindValue(':limit', $por_pagina, PDO::PARAM_INT);
        $lista->bindValue(':offset', $offset, PDO::PARAM_INT);

        $lista->execute();
        $mensagens = $lista->fetchAll(PDO::FETCH_ASSOC);
        foreach ($mensagens as $dados): ?>
                                              <tr class="odd gradeX">
                                                <td><?= $dados['nomeUsuario'];?></td>
                                                <td><?= $dados['mensagemUsuario'];?></td>
                                                <td><?= $dados['dataMensagem'];?></td>
                                                </tr>
                                                 <?php endforeach ; ?>
                                            </tbody>
                                        </table>
                </div>
            </div>
              <div class="col-lg-12 text-center">
                <nav>
                <ul class="pagination">
                    <!-- Botão anterior -->
                    <li class="page-item <?= ($pagina == 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?pagina=<?= $pagina-1 ?>"  id="btn-paginacao">Anterior</a>
                    </li>

                    <!-- Números -->
                    <?php for($i = 1; $i <= $total_paginas; $i++): ?>
                        <li class="page-item <?= ($i == $pagina) ? 'active' : '' ?>">
                            <a class="page-link" href="?pagina=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                    <!-- Próximo -->
                    <li class="page-item <?= ($pagina == $total_paginas) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?pagina=<?= $pagina+1 ?>" >Próxima</a>
                    </li>

                </ul>
                </nav>

                </div>

    </section>
    <!-- Footer Section Begin -->
<br><br><br><br>
    <!-- Footer Section Begin -->
    <footer class="footer-section"  id="footer-site">
        <div class="container">
            <div class="row">
                
                </div>
            </div>
        </div>
        <div class="copyright-reserved" id="footer-site">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="copyright-text text-center">
                            <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
Copyright &copy;Robertosoft10 - 
<?php 
$hoje = date('Y');
 echo $hoje;?>
<!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
                        </div>
                        <div class="payment-pic">
                            <img src="img/payment-method.png" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->

    <!-- Js Plugins -->
    <script src="../Components/js/jquery-3.3.1.min.js"></script>
    <script src="../Components/js/bootstrap.min.js"></script>
    <script src="../Components/js/jquery-ui.min.js"></script>
    <script src="../Components/js/jquery.countdown.min.js"></script>
    <script src="../Components/js/jquery.nice-select.min.js"></script>
    <script src="../Components/js/jquery.zoom.min.js"></script>
    <script src="../Components/js/jquery.dd.min.js"></script>
    <script src="../Components/js/jquery.slicknav.js"></script>
    <script src="../Components/js/owl.carousel.min.js"></script>
    <script src="../Components/js/main.js"></script>
</body>

</html>