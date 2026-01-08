<?php
include_once __DIR__. '/../private/classConexao.php';

class User{
    private $conexao;
    private $usuario = "tb_usuarios";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConexaoDb();
    }
    public function salvarUser($nomeUser, $cpfUser, $emailUser, $senhaUser, $dataUser){
      
    $senhaUser = password_hash($senhaUser, PASSWORD_DEFAULT);
    $sql = "INSERT INTO $this->usuario(nomeUser,  cpfUser,  emailUser,  senhaUser,  dataUser)VALUES(:nomeUser, :cpfUser, :emailUser, :senhaUser, :dataUser)";
    $salvar = $this->conexao->prepare($sql);
    $salvar->bindParam(":nomeUser", $nomeUser);
    $salvar->bindParam(":cpfUser", $cpfUser);
    $salvar->bindParam(":emailUser", $emailUser);
    $salvar->bindParam(":senhaUser", $senhaUser);
    $salvar->bindParam(":dataUser", $dataUser);
     if($salvar->execute()){
        return true;
     }
    return false;
}

     public function loginUser($emailUser, $senhaUser){
        $sql = "SELECT * FROM $this->usuario WHERE emailUser = :emailUser";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam(":emailUser", $emailUser);
        $busca->execute();

        $user = $busca->fetch(PDO::FETCH_ASSOC);
        if($user && password_verify($senhaUser, $user['senhaUser'])){
            session_start();
            $_SESSION['idUser'] = $user['idUser'];
            $_SESSION['nomeUser'] = $user['nomeUser'];
            $_SESSION['cpfUser'] = $user['cpfUser'];
             $_SESSION['emailUser'] = $user['emailUser'];
            $_SESSION['senhaUser'] = $user['senhaUser'];
             $_SESSION['dataUser'] = $user['dataUser'];
            return true;
        }
        return false;
    }
   
    public function listaUser(){
        $sql = "SELECT * FROM $this->usuario";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public function atualizaUser($idUser, $nomeUser, $cpfUser, $emailUser, $senhaUser){
         $senhaUser = password_hash($senhaUser, PASSWORD_DEFAULT);
        $sql = "UPDATE $this->usuario SET nomeUser=:nomeUser, cpfUser=:cpfUser, emailUser=:emailUser, senhaUser=:senhaUser WHERE idUser = :idUser";
        $atualiza = $this->conexao->prepare($sql);
        $atualiza->bindParam(":idUser", $idUser);
        $atualiza->bindParam(":nomeUser", $nomeUser);
        $atualiza->bindParam(":cpfUser", $cpfUser);
        $atualiza->bindParam(":emailUser", $emailUser);
        $atualiza->bindParam(":senhaUser", $senhaUser);

         if($atualiza->execute()){
            return true;
         }
        return false;
        }

        public function deletaUser($idUser){
            $sql = "DELETE FROM $this->usuario  WHERE idUser = :idUser";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":idUser", $idUser);
            return $delete->execute();

        }
        
}
?>