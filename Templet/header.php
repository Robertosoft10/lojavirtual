<?php 
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">

    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="">
        <meta name="author" content="">

        <title>Admin Loja Virtual</title>

        <!-- Bootstrap Core CSS -->
        <link href="../Bootstrap/css/bootstrap.min.css" rel="stylesheet">

        <!-- MetisMenu CSS -->
        <link href="../Bootstrap/css/metisMenu.min.css" rel="stylesheet">

        <!-- DataTables CSS -->
        <link href="../Bootstrap/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../Bootstrap/css/dataTables/dataTables.responsive.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../Bootstrap/css/startmin.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../Bootstrap/css/font-awesome.min.css" rel="stylesheet" type="text/css">
        <link href="../Bootstrap/style.css" rel="stylesheet" type="text/css">
        <script src="../Bootstrap/grafico.js"></script>
    </head>

    <body>

        <div id="wrapper">

            <!-- Navigation -->
            <nav class="navbar navbar-fixed-top" role="navigation" id="barra-topo">
                <div class="navbar-header" id="barra-topo">
                    <a class="navbar-brand" href="" id="barra-topo">Loja Virtual </a>
                </div>

                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".navbar-collapse" id="barra-topo">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <ul class="nav navbar-right navbar-top-links">
                    <li class="dropdown navbar-inverse">
                    </li>
                    <li class="dropdown" id="barra-topo">
                        <a class="dropdown-toggle" data-toggle="dropdown" href="#" id="link-barra-topo2">
                          Usuário:  <i class="fa fa-user fa-fw"></i> <?=  $_SESSION['nomeUser'];?>  <b class="caret"></b>
                        </a>
                        <ul class="dropdown-menu dropdown-user">
                            <li id="link-barra-topo3">
                                <a href="perfil-usuario.php" id="link-barra-topo3"><i class="fa fa-user fa-fw"></i> perfil</a>
                            </li>
                            <li  id="link-barra-topo3">
                                <a href="../Private/logout.php" id="link-barra-topo3"><i class="fa fa-sign-out fa-fw"></i> Sair</a>
                            </li>
                        </ul>
                    </li>
                       <li>
                        <a href="../Private/logout.php" id="barra-topo">
                            <button class="btn btn-default"><i class="fa fa-sign-out fa-fw"></i> Sair</button>
                        </a>
                    </li>
                </ul>
                <!-- /.navbar-top-links -->
            </nav>

            <aside class="sidebar navbar-default" role="navigation" id="barra-menu">
                <div class="sidebar-nav navbar-collapse">
                    <ul class="nav" id="side-menu">
                        <li class="sidebar-search">
                            <div class="input-group custom-search-form" id="logo-pagina-menu">
                           <br>  <br>
                            </div>
                            <!-- /input-group -->
                        </li>
                        <li id="link-menu">
                            <a href="itens.php"  id="link-menu"><i class="fa fa-barcode fa-fw"></i> Itens</a>
                           </li>
                             <li  id="link-menu">
                            <a href="categorias.php"  id="link-menu"><i class="fa fa-cubes fa-fw"></i> Categorias </a>
                             </li>
                            <li  id="link-menu">
                            <a href="anuncios.php"  id="link-menu"><i class="fa fa-television fa-fw"></i> Anúncios </a>
                             </li>
                             <li  id="link-menu">
                            <a href="mensagens.php"  id="link-menu"><i class="fa fa-envelope fa-fw"></i> Mensagens </a>
                             </li>
                             <li  id="link-menu">
                            <a href="clientes.php"  id="link-menu"><i class="fa fa-users fa-fw"></i> Clientes</a>
                             </li>
                            <li id="link-menu">
                            <a href="vendas.php" id="link-menu"><i class="fa fa-shopping-basket fa-fw"></i> Vendas</a>
                            </li>
                             <li  id="link-menu">
                            <a href="loja.php"  id="link-menu"><i class="fa fa-institution fa-fw"></i> Loja </a>
                             </li>
                             <li id="link-menu">
                            <a href="usuarios.php" id="link-menu"><i class="fa fa-user fa-fw"></i> Usuários</a>
                            </li>
                    </ul>
                </div>
            </aside>
            <!-- /.sidebar -->
