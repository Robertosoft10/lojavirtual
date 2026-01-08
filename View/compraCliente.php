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
                <div class="col-lg-12">
                    <strong> Compra</strong><br>
                        <?php
                        include_once '../Private/conexao.php';
                        $idVenda = $_GET['idVenda'];
                        $sql = "SELECT * FROM tb_vendas V INNER JOIN tb_clientes C ON V.cliente = C.idCliente WHERE idVenda = '$idVenda'";
                        $lista = $conexao->query($sql);
                        $dado = $lista->fetch(PDO::FETCH_ASSOC);
                        echo 'Nº da Compra: '.$dado['idVenda'].'<br>';
                        echo 'Cliente: '.$dado['clienteNome'].'<br>';
                        $cpf = $dado['cpfCliente'];
                            $um     = substr($cpf, 0, 3);
                            $dois   = substr($cpf, 3, 3);
                            $tres   = substr($cpf, 6, 3);
                            $quatro = substr($cpf, 9, 2);
                            $listar_cpf = "$um.$dois.$tres-$quatro";
                            $listar_cpf = "$um.$dois.$tres-$quatro";
                        echo 'Cpf do Cliente: '.$um.'.xxx.xxx-'.$quatro.'<br>';
                        echo 'Valor da Compra: R$ '.number_format($dado['valorCompra'], 2, ',', '.').'<br>';
                        echo 'Forma Pagt: '.$dado['formaPagamento'].'<br>';
                        $ultimos_digitos = substr($dado['numeroCartao'], -3);
                        echo 'Número do Cartão: xxx xxx xxxx  '.$ultimos_digitos.'<br>';
                        echo 'Núm. Parcelas: '.$dado['parcelas'].'<br>';
                        $valor_parcela = $dado['valorCompra'] / $dado['parcelas'];
                        echo 'Valor da Parcela: R$ '.number_format($valor_parcela, 2, ',', '.').'<br>';
                        echo 'Data da Compra: '.$dado['dataCompra'].'<br>';
                        echo 'Endereço: '.$dado['endereco'].'<br>';
                        echo 'Cep / Cidade: '.$dado['cepcidade'].'<br>';
                        ?>
                    <table class="table table-striped table-hover">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Id</th>
                                                    <th>Item</th>
                                                    <th>Preço</th>
                                                    <th>Quant.</th>
                                                    <th>Sub-Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                include_once '../Private/conexao.php';
                                                $sql = "SELECT * FROM tb_itensVendas IV INNER JOIN tb_vendas V ON IV.venda = V.idVenda INNER JOIN tb_itens I ON IV.item = I.idItem  WHERE idVenda = '$idVenda'";
                                                $lista = $conexao->query($sql);
                                                foreach($lista as $dados):?>
                                                <tr class="odd gradeX">
                                                    <td><img src="<?= "../Imagens/itens/".$dados['fotoItem'];?>" id="img-carrinho"></td>
                                                    <td><?= $dados['idItem'];?></td>
                                                    <td><?= $dados['nomeItem'];?></td>
                                                    <td>R$ <?= number_format($dados['valorItem'], 2, ',', '.');?></td>
                                                    <td><?= $dados['quantia'];?></td>
                                                     <td>R$ <?= number_format($dados['sub_total'], 2, ',', '.');?></td>
                                           </tr>
                                       <?php endforeach ; ?>
                                           </tbody>
                                        </table>
                                    </div>
                                     <div class="col-lg-12">
                                    <a href="../Admin/nota.php?idVenda=<?= $dado['idVenda'];?>" target="_blank" class="btn btn-default" id="btn-mais"><i class="fa fa-print"></i> Imprimir</a>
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
</body>

</html>