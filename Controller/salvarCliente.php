<?php
session_start();
include_once '../Private/conexao.php';

function verificaCadastro(PDO $conexao, string $clienteEmail): bool {
    $sql = "SELECT * FROM tb_clientes WHERE clienteEmail = :clienteEmail";
    $stmt = $conexao->prepare($sql);
    $stmt->bindValue(':clienteEmail', $clienteEmail, PDO::PARAM_STR);
    $stmt->execute();

    return $stmt->fetchColumn() !== false;
}
$clienteEmail = trim($_POST['clienteEmail']);

if (verificaCadastro($conexao, $clienteEmail)) {
   $_SESSION['cliente_existe'] = "Este e-mail já possui cadastro em nosso site";
    header('location: ../View/cadastro.php');
} else {
include_once __DIR__. '/../Models/classClientes.php';

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $cliente = new Cliente();
    $salvar = $cliente->salvarCliente($_POST['clienteNome'], $_POST['clienteEmail'], $_POST['clienteSenha'], $_POST['dataCliente']);
    if($salvar == true){
        $_SESSION['cliente_salvo_ok'] = "Cadastro realizado com sucesso!";
    header('location: /../lojavirtual/index.php');
}else{
    $_SESSION['cliente_salvo_erro'] = "Erro cadastro não realizado!";
        header('location: ../View/cadastro.php');
}
}
}
?>