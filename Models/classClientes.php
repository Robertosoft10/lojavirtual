<?php
include_once __DIR__. '/../private/classConexao.php';

class Cliente{
    private $conexao;
    private $clientes = "tb_clientes";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConexaoDb();
    }
    public function salvarCliente($clienteNome, $clienteEmail, $clienteSenha, $dataCliente){
      
    $clienteSenha = password_hash($clienteSenha, PASSWORD_DEFAULT);
    $sql = "INSERT INTO $this->clientes(clienteNome,  clienteEmail,  clienteSenha,  dataCliente)VALUES(:clienteNome, :clienteEmail, :clienteSenha, :dataCliente)";
    $salvar = $this->conexao->prepare($sql);
    $salvar->bindParam(":clienteNome", $clienteNome);
    $salvar->bindParam(":clienteEmail", $clienteEmail);
    $salvar->bindParam(":clienteSenha", $clienteSenha);
    $salvar->bindParam(":dataCliente", $dataCliente);
     if($salvar->execute()){
        return true;
     }
    return false;
}

     public function loginCliente($clienteEmail, $clienteSenha){
        $sql = "SELECT * FROM $this->clientes WHERE clienteEmail = :clienteEmail";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam(":clienteEmail", $clienteEmail);
        $busca->execute();

        $cliente = $busca->fetch(PDO::FETCH_ASSOC);
        if($cliente && password_verify($clienteSenha, $cliente['clienteSenha'])){
            session_start();
            $_SESSION['idCliente'] = $cliente['idCliente'];
            $_SESSION['clienteNome'] = $cliente['clienteNome'];
            $_SESSION['clienteEmail'] = $cliente['clienteEmail'];
            $_SESSION['clienteSenha'] = $cliente['clienteSenha'];
            $_SESSION['dataCliente'] = $cliente['dataCliente'];
            return true;
        }
        return false;
    }
   
    public function listaClientes(){
        $sql = "SELECT * FROM $this->clientes";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }

        public function deletaCliente($idCliente){
            $sql = "DELETE FROM $this->clientes  WHERE idCliente = :idCliente";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":idCliente", $idCliente);
            return $delete->execute();

        }
        
}
?>