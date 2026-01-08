<?php
include_once __DIR__. '/../private/classConexao.php';

class Mensagem{
    private $conexao;
    private $mensagens = "tb_mensagens";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConexaoDb();
    }
    public function salvarMensagem($nomeUsuario, $emailUsuario, $mensagemUsuario, $dataMensagem){
      
    $sql = "INSERT INTO $this->mensagens(nomeUsuario, emailUsuario, mensagemUsuario, dataMensagem)VALUES(:nomeUsuario, :emailUsuario, :mensagemUsuario, :dataMensagem)";
    $salvar = $this->conexao->prepare($sql);
    $salvar->bindParam(":nomeUsuario", $nomeUsuario);
    $salvar->bindParam(":emailUsuario", $emailUsuario);
    $salvar->bindParam(":mensagemUsuario", $mensagemUsuario);
    $salvar->bindParam(":dataMensagem", $dataMensagem);
     if($salvar->execute()){
        return true;
     }
    return false;
}

    public function listaMensagens(){
        $sql = "SELECT * FROM $this->mensagens";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }


        public function deletaMensagem($idMensagem){
            $sql = "DELETE FROM $this->mensagens  WHERE idMensagem = :idMensagem";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":idMensagem", $idMensagem);
            return $delete->execute();

        }
        
}
?>