<?php session_start();?>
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
        <link href="../Bootstrap/Components/css/metisMenu.min.css" rel="stylesheet">

        <!-- DataTables CSS -->
        <link href="../Bootstrap/css/dataTables/dataTables.bootstrap.css" rel="stylesheet">

        <!-- DataTables Responsive CSS -->
        <link href="../Bootstrap/css/dataTables/dataTables.responsive.css" rel="stylesheet">

        <!-- Custom CSS -->
        <link href="../Bootstrap/css/startmin.css" rel="stylesheet">

        <!-- Custom Fonts -->
        <link href="../Bootstrap/css/font-awesome.min.css" rel="stylesheet" type="text/css">
         <link href="../Bootstrap/style.css" rel="stylesheet" type="text/css">
    </head>
    <body>
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-md-offset-4">
                    <div class="login-panel">
                        <div class="panel-body text-center" id="logo-index">
                         <small id="logo1-index">Admin </small><small id="logo2-index">Loja Virtual </small>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-md-offset-4">
                    <div class="login-panel panel panel-default">
                        <div class="panel-heading text-center" id="barra-login">
                          Login
                        </div>
                        <div class="panel-body text-center">
                            <form role="form" action="../Private/loginAdmin.php" method="post">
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

                                 <?php if(isset($_SESSION['loginErro'])){?>
                                <div class="alert alert-danger" role="alert">
                                 <?= $_SESSION['loginErro'];?>
                                 </div>
                                <?php unset($_SESSION['loginErro']); } ?>
                                <fieldset>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="E-mail" name="emailUser" type="email" id="input-login">
                                    </div>
                                    <div class="form-group">
                                        <input class="form-control" placeholder="Senha" name="senhaUser" type="password" id="input-login">
                                    </div>
                                    <button class="btn btn-default btn-block" id="btn-login"><i class="fa fa-sign-in"></i> Entrar</button>
                                    <hr>
                                    <a href="usuario-inicial.php" id="link-cadastro-index"><i class="fa fa-pencil"></i> Cadastro</a>
                                </fieldset>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
         <!-- jQuery -->
        <script src="../Bootstrap/js/jquery.min.js"></script>

        <!-- Bootstrap Core JavaScript -->
        <script src="../Bootstrap/js/bootstrap.min.js"></script>

        <!-- Metis Menu Plugin JavaScript -->
        <script src="../Bootstrap/js/metisMenu.min.js"></script>

        <!-- DataTables JavaScript -->
        <script src="../Bootstrap/js/dataTables/jquery.dataTables.min.js"></script>
        <script src="../Bootstrap/js/dataTables/dataTables.bootstrap.min.js"></script>

        <!-- Custom Theme JavaScript -->
        <script src="../Bootstrap/js/startmin.js"></script>

        <!-- Page-Level Demo Scripts - Tables - Use for reference -->
        <script>
            $(document).ready(function () {
                $('#dataTables-example').DataTable({
                    responsive: true
                });
            });
        </script>