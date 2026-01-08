<?php 
session_start();
 include_once __DIR__. '/Private/conexao.php';
$sql = "SELECT * FROM tb_anuncios";
$busca = $conexao->query($sql);
$dadoAnuncio = $busca->fetch(PDO::FETCH_ASSOC);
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
    <link rel="stylesheet" href="Components/css/bootstrap.min.css" type="text/css">
    <link rel="stylesheet" href="Components/css/font-awesome.min.css" type="text/css">
    <link rel="stylesheet" href="Components/css/themify-icons.css" type="text/css">
    <link rel="stylesheet" href="Components/css/elegant-icons.css" type="text/css">
    <link rel="stylesheet" href="Components/css/owl.carousel.min.css" type="text/css">
    <link rel="stylesheet" href="Components/css/nice-select.css" type="text/css">
    <link rel="stylesheet" href="Components/css/jquery-ui.min.css" type="text/css">
    <link rel="stylesheet" href="Components/css/slicknav.min.css" type="text/css">
    <link rel="stylesheet" href="Components/css/style.css" type="text/css">
    <link rel="stylesheet" href="Components/style.css" type="text/css">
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
                       <a id="link-topo" href="View/minhasCompras.php?idCliente=<?= $_SESSION['idCliente'];?>"><i class="fa fa-shopping-cart"></i> Minhas Compras</a>
                        <a id="link-topo" href="Private/logout_site.php"><i class="fa fa-sign-out"></i> Sair</a>
                   <?php }else{?>
                       <a id="link-topo" href="View/login.php"><i class="fa fa-shopping-cart"></i> Minhas Compras</a>
                       <a id="link-topo" href="View/login.php"><i class="fa fa-sign-in"></i> Login</a>
                       <a id="link-topo" href="View/cadastro.php"><i class="fa fa-edit"></i> Cadastrar - se </a>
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
                                <a href="View/carrinho.php">
                                    <button class="btn btn-default-btn" id="btn-carrinho">
                                    <i class="fa fa-shopping-cart"></i> Carrinho de Compras</button>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
          <?php if(isset($_SESSION['cliente_salvo_ok'])){?>
        <div class="alert alert-success text-center" role="alert">
            <?= $_SESSION['cliente_salvo_ok'];?>
            </div>
        <?php unset($_SESSION['cliente_salvo_ok']); } ?>

          <?php if(isset($_SESSION['clienteLogado'])){?>
        <div class="alert alert-success text-center" role="alert">
            <?= $_SESSION['clienteLogado'];?>
            </div>
        <?php unset($_SESSION['clienteLogado']); } ?>

          <?php if(isset($_SESSION['compra_ok'])){?>
        <div class="alert alert-success text-center" role="alert">
            <?= $_SESSION['compra_ok'];?>
            </div>
        <?php unset($_SESSION['compra_ok']); } ?>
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
                        <li><a href="index.php">
                        <i class="fa fa-home"></i> Início</a></li>
                        <li><a href="View/itens.php">
                        <i class="fa fa-tags"></i> Itens</a></li>
                        <li><a href="View/contato.php">
                        <i class="fa fa-phone"></i> Fale Conosco</a></li>
                    </ul>
                </nav>
                <div id="mobile-menu-wrap"></div>
            </div>
        </div>
    </header>
    <!-- Header End -->
    <!-- Hero Section Begin -->
    <section class="hero-section">
        <div class="hero-items owl-carousel">
            <div class="single-hero-items set-bg" data-setbg="<?= "Imagens/anuncios/".$dadoAnuncio['imagemSite'];?>">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-5">
                            <span id="msg-index"><?= $dadoAnuncio['mensagem'];?></span>
                            <h1  id="propg-index"><?= $dadoAnuncio['anuncio'];?></h1>
                        </div>
                    </div>
                    <div class="off-card"  id="desc-index" >
                        <h2>R$ <?= $dadoAnuncio['desconto'];?></h2>
                    </div>
                </div>
            </div>
    </section>
    <hr>
    <!-- Hero Section End -->
    <!-- Women Banner Section Begin -->
    <section class="women-banner spad">
        <div class="container-fluid">
            <div class="row">
                <?php
                $sql = "SELECT * FROM tb_itens WHERE genero = 'F'";
                $busca = $conexao->query($sql);
                $dadoItemF = $busca->fetch(PDO::FETCH_ASSOC);
                ?>
                <div class="col-lg-3">
                    <div class="product-large set-bg" data-setbg="<?= "Imagens/itens/".$dadoItemF['fotoItem'];?>">
                             <?php if($dadoItemF['genero'] == 'F'){
                        echo '<h3  id="title-img-prop">Feminino</h3>'; } ?>
                        <a href="View/itensFeminio.php">
                        <button class="btn btn-default-btn" id="btn-mais">
                        <i class="fa fa-plus"></i> Mais</button>
                        </a>
                    </div>
                </div>
                <div class="col-lg-8 offset-lg-1">
                    <div class="product-slider owl-carousel">
                <?php
                $sql = "SELECT * FROM tb_itens WHERE genero = 'F'";
                $consulta_femin = $conexao->query($sql);
                 while($dadosF = $consulta_femin->fetch(PDO::FETCH_ASSOC)):
                 ?>
                        <div class="product-item">
                            <div class="pi-pic">
                                <img src="<?= "Imagens/itens/".$dadosF['fotoItem'];?>" alt="">
                                <ul>
                                    <li class="w-icon active"><a href="View/carrinho.php" id="icon-carrinho"><i class="fa fa-shopping-cart"></i></a></li>
                                    <li class="quick-view"><a href="View/carrinho.php" id="nome-compra"> Comprar</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name" id="nome-item"><?= $dadosF['nomeItem'];?></div>
                                <a href="">
                                    <h5 id="descricao-item"><?= $dadosF['descricao'];?></h5>
                                </a>
                                <div class="product-price" id="valor-item">R$ 
                                   <?= $dadosF['valorItem'];?>
                                
                                </div>
                            </div>
                        </div>
                        <!-- ================== fim da imagem =============== -->
                        <?php endwhile; ?>
                   
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Women Banner Section End -->
    <!-- Man Banner Section Begin -->
    <section class="man-banner spad">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="product-slider owl-carousel">
                       <?php
                $sql = "SELECT * FROM tb_itens WHERE genero = 'M'";
                $consulta_masc = $conexao->query($sql);
                 while($dadosM = $consulta_masc->fetch(PDO::FETCH_ASSOC)):
                 ?>
                        <div class="product-item">
                            <div class="pi-pic">
                               <img src="<?= "Imagens/itens/".$dadosM['fotoItem'];?>" alt="">
                                <ul>
                                   <li class="w-icon active"><a href="View/carrinho.php" id="icon-carrinho"><i class="fa fa-shopping-cart"></i></a></li>
                                     <li class="quick-view"><a href="View/carrinho.php" id="nome-compra"> Comprar</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="pi-text">
                                <div class="catagory-name"  id="nome-item"> <?= $dadosM['nomeItem'];?></div>
                                <a href="">
                                    <h5 id="descricao-item"> <?= $dadosM['descricao'];?></h5>
                                </a>
                                <div class="product-price" id="valor-item">
                                    R$  <?= $dadosM['valorItem'];?>
                                </div>
                            </div>
                        </div>
                        <!-- ================== fim da imagem =============== -->
                    <?php endwhile; ?>
                    </div>
                </div>
                 <?php
                $sql = "SELECT * FROM tb_itens WHERE genero = 'M'";
                $busca = $conexao->query($sql);
                $dadoItemM = $busca->fetch(PDO::FETCH_ASSOC);
                ?>
                <div class="col-lg-3 offset-lg-1">
                    <div class="product-large set-bg m-large" data-setbg="<?= "Imagens/itens/".$dadoItemM['fotoItem'];?>">
                        <?php if($dadoItemM['genero'] == 'M'){
                        echo '<h3  id="title-img-prop">Masculino</h3>'; } ?>
                       <a href="View/itensMasculino.php">
                        <button class="btn btn-default-btn"  id="btn-mais">
                        <i class="fa fa-plus"></i> Mais</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Man Banner Section End -->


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
    <script src="Components/js/jquery-3.3.1.min.js"></script>
    <script src="Components/js/bootstrap.min.js"></script>
    <script src="Components/js/jquery-ui.min.js"></script>
    <script src="Components/js/jquery.countdown.min.js"></script>
    <script src="Components/js/jquery.nice-select.min.js"></script>
    <script src="Components/js/jquery.zoom.min.js"></script>
    <script src="Components/js/jquery.dd.min.js"></script>
    <script src="Components/js/jquery.slicknav.js"></script>
    <script src="Components/js/owl.carousel.min.js"></script>
    <script src="Components/js/main.js"></script>
</body>

</html>