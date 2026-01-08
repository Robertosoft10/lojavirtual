<?php
include_once __DIR__. '/../private/classConexao.php';

class Categoria{
    private $conexao;
    private $categorias = "tb_categorias";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConexaoDb();
    }
    public function salvarCategoria($categoria, $dataCategoria){
      
    $sql = "INSERT INTO $this->categorias(categoria, dataCategoria)VALUES(:categoria, :dataCategoria)";
    $salvar = $this->conexao->prepare($sql);
    $salvar->bindParam(":categoria", $categoria);
    $salvar->bindParam(":dataCategoria", $dataCategoria);
     if($salvar->execute()){
        return true;
     }
    return false;
}

    public function listaCategorias(){
        $sql = "SELECT * FROM $this->categorias";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }

    public function atualizaCategoria($idCategoria, $categoria){
    
        $sql = "UPDATE $this->categorias SET categoria=:categoria WHERE idCategoria = :idCategoria";
        $atualiza = $this->conexao->prepare($sql);
        $atualiza->bindParam(":idCategoria", $idCategoria);
        $atualiza->bindParam(":categoria", $categoria);

         if($atualiza->execute()){
            return true;
         }
        return false;
    }

        public function deletaCategoria($idCategoria){
            $sql = "DELETE FROM $this->categorias  WHERE idCategoria = :idCategoria";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":idCategoria", $idCategoria);
            return $delete->execute();

        }
        
}
?>