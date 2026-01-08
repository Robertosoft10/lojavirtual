<?php
session_start();
include_once __DIR__. '/../Models/classClientes.php';
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $cliente = new Cliente();
    if($cliente->loginCliente($_POST['clienteEmail'], $_POST['clienteSenha'])){
      $_SESSION['clienteLogado'] = "Login efetuado com sucesso!";
        header('location: /../lojavirtual/index.php');
        exit();
    }else{
        $_SESSION['clienteLoginErro'] = "Falha! E-mail ou senha invalido";
          header('location: ../View/login.php');
        exit();
    }
}
?>