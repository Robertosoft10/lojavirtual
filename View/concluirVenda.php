<?php 
session_start();
 include_once __DIR__. '/../Private/conexao.php';
if(!isset($_SESSION['carrinho'])){
    $_SESSION['carrinho'] = array();
  }
  if(isset($_GET['acao'])){
 
      if($_GET['acao'] == 'idItem'){
          $idItem = intval($_GET['idItem']);
          if(!isset($_SESSION['carrinho'][$idItem])){
              $_SESSION['carrinho'][$idItem] = 1;
          }else{
            $_SESSION['carrinho'][$idItem] += 1;
        }
    }
     if($_GET['acao'] == 'atualizarQuantia'){
        if(is_array(@$_POST['atualizar'])){
          foreach($_POST['atualizar'] as $idItem => $quantia) {
            $idItem = intval($idItem);
            $quantia = intval($quantia);
            if(!empty($quantia) || $quantia <> 0){
              $_SESSION['venda'][$idItem] = $quantia;
          }else{
              unset($_SESSION['venda'][$idItem]);
          }
      }
  }
  }
     }
     include_once __DIR__. '/../Private/conexao.php';
 $total_compra = 0;
foreach ($_SESSION['carrinho'] as $idItem => $quantia) {
$sql = "SELECT * FROM tb_itens WHERE idItem = '$idItem'";
$busca = $conexao->query($sql);
$dado = $busca->fetch(PDO::FETCH_OBJ);
$sub_total = $dado->valorItem * $quantia;
$total_compra += $dado->valorItem * $quantia;
} 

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
    <link rel="stylesheet" href="../Bootstrap/ajax.js" >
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
         <?php if(isset($_SESSION['cliente_existe'])){?>
        <div class="alert alert-danger text-center" role="alert">
            <?= $_SESSION['cliente_existe'];?>
            </div>
        <?php unset($_SESSION['cliente_existe']); } ?>

          <?php if(isset($_SESSION['cliente_salvo_erro'])){?>
        <div class="alert alert-success text-center" role="alert">
            <?= $_SESSION['cliente_salvo_erro'];?>
            </div>
        <?php unset($_SESSION['cliente_salvo_erro']); } ?>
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
    <div class="register-login-section spad">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 offset-lg-3">
                    <div class="register-form">
                        <h2>Finalizar Compra</h2>
                        <form action="../Controller/salvarCompra.php" method="post">
                           <h3>Total: R$ <?= number_format(@$total_compra, 2, ',', '.');?></h3><br>
                           <strong>Selecione a forma de pagamento: *</strong>
                            <div class="group-input">
                                <select type="text" id="meuSelect" class="form-control" name="formaPagamento">
                                <option>Boleto</option>
                                <option>Cartão</option>
                                <option>Pix</option>
                            </select>
                            </div>
                             <div class="group-input">
                                <input type="text" name="cpfCliente" placeholder="Seu CPF  Apenas os números *" required="" maxlength="11">
                            </div>
                             <div class="group-input">
                                <input type="text" name="endereco" placeholder="Endereço para entrega *" required="" >
                            </div>
                             <div class="group-input">
                                <input type="text" name="cepcidade" placeholder="Cep e Cidade *" required="">
                            </div>
                             <div class="form-group" id="inputOculto">
                             <label>Número do cartão: *</label>
                             <input type="number" class="form-control" name="numeroCartao" placeholder="Apenas números"> 
                             </div>
                             <div class="form-group" id="inputOculto2">
                             <label>Número de Parcelas: *</label>
                              <select type="text"  class="form-control" name="parcelas">
                                <option>1</option>
                                <option>2</option>
                                <option>3</option>
                                 <option>4</option>
                                <option>5</option>
                                <option>6</option>
                                 <option>7</option>
                                <option>8</option>
                                <option>9</option>
                                 <option>10</option>
                                <option>11</option>
                                <option>12</option>
                            </select>
                             </div>
                              <div class="form-group" id="inputOculto3">
                             <label>Senha do cartão: *</label>
                             <input type="number" class="form-control" name="senhaCartao" placeholder="Apenas números" > 
                             </div>
                              <div class="form-group" id="inputOculto4">
                             <label>Chave Pix: </label>
                             <img src="../Imagens/qrcode.png">
                             </div>
                             <input type="hidden" class="form-control" name="valorCompra" value="<?= $total_compra;?>">
                              <input type="hidden" class="form-control" name="cliente" value="<?= $_SESSION['idCliente'];?>">
                            <?php
                            date_default_timezone_set('America/Sao_Paulo');
                                $dataCompra = date('d-m-Y H:i:s');
                                ?>
                                <input type="hidden" class="form-control" name="dataCompra" value="<?= $dataCompra;?>">
                            <button type="submit" class="site-btn register-btn" id="btn-salvar-cadastro-user">Concluir Compra</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
        </div>
    </div>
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

        <script>
      $(document).ready(function() {
        $('#inputOculto').hide();
         $('#inputOculto2').hide();
          $('#inputOculto3').hide();
        $('#meuSelect').change(function() {
            if ($('#meuSelect').val() == 'Cartão') {
                $('#inputOculto').show();
                 $('#inputOculto2').show();
                  $('#inputOculto3').show();
            }else{
                $('#inputOculto').hide();
                 $('#inputOculto2').hide();
                 $('#inputOculto3').hide();
            }
        });
    });
      $(document).ready(function() {
        $('#inputOculto4').hide();
        $('#meuSelect').change(function() {
            if ($('#meuSelect').val() == 'Pix') {
                  $('#inputOculto4').show();
            }else{
                $('#inputOculto4').hide();
            }
        });
    });
    </script>
</body>

</html>