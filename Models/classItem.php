<?php
include_once __DIR__. '/../private/classConexao.php';

class Item{
    private $conexao;
    private $item = "tb_itens";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConexaoDb();
    }
    public function salvaritem($nomeItem, $precoItem, $valorItem, $quantidade, $genero, $categoriaItem, $fotoItem, $descricao, $dataItem){
        if(isset($_FILES['fotoItem'])){
           $extensao = strtolower(substr($_FILES['fotoItem']['name'], -4));
           $fotoItem = sha1(time()) . $extensao;
           $diretorio = "../Imagens/itens/";
           move_uploaded_file($_FILES['fotoItem']['tmp_name'], $diretorio.$fotoItem);
      
    $sql = "INSERT INTO $this->item(nomeItem, precoItem, valorItem, quantidade, genero, categoriaItem, fotoItem, descricao, dataItem)VALUES(:nomeItem, :precoItem, :valorItem, :quantidade, :genero, :categoriaItem, :fotoItem, :descricao, :dataItem)";
    $salvar = $this->conexao->prepare($sql);
    $salvar->bindParam(":nomeItem", $nomeItem);
    $salvar->bindParam(":precoItem", $precoItem);
    $salvar->bindParam(":valorItem", $valorItem);
    $salvar->bindParam(":quantidade", $quantidade);
    $salvar->bindParam(":genero", $genero);
    $salvar->bindParam(":categoriaItem", $categoriaItem);
    $salvar->bindParam(":fotoItem", $fotoItem);
    $salvar->bindParam(":descricao", $descricao);
    $salvar->bindParam(":dataItem", $dataItem);

     if($salvar->execute()){
        return true;
     }
    return false;
}
}

    public function listaItem(){
        $sql = "SELECT * FROM $this->item";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }

    public function atualizaFotoItem($idItem, $fotoItem){
        if(isset($_FILES['fotoItem'])){
           $extensao = strtolower(substr($_FILES['fotoItem']['name'], -4));
           $fotoItem = sha1(time()) . $extensao;
           $diretorio = "../Imagens/itens/";
           move_uploaded_file($_FILES['fotoItem']['tmp_name'], $diretorio.$fotoItem);
        $sql = "UPDATE $this->item SET fotoItem=:fotoItem WHERE idItem = :idItem";
        $atualiza = $this->conexao->prepare($sql);
        $atualiza->bindParam(":idItem", $idItem);
        $atualiza->bindParam(":fotoItem", $fotoItem);

         if($atualiza->execute()){
            return true;
         }
        return false;
        }
    }
    public function atualizaItem($idItem, $nomeItem, $precoItem, $valorItem, $quantidade, $genero, $categoriaItem, $descricao){
    
        $sql = "UPDATE $this->item SET nomeItem=:nomeItem, precoItem=:precoItem, valorItem=:valorItem, quantidade=:quantidade, categoriaItem=:categoriaItem, genero=:genero, categoriaItem=:categoriaItem, descricao=:descricao WHERE idItem = :idItem";
        $atualiza = $this->conexao->prepare($sql);
        $atualiza->bindParam(":idItem", $idItem);
        $atualiza->bindParam(":nomeItem", $nomeItem);
        $atualiza->bindParam(":precoItem", $precoItem);
        $atualiza->bindParam(":valorItem", $valorItem);
        $atualiza->bindParam(":quantidade", $quantidade);
        $atualiza->bindParam(":genero", $genero);
        $atualiza->bindParam(":categoriaItem", $categoriaItem);
        $atualiza->bindParam(":descricao", $descricao);

         if($atualiza->execute()){
            return true;
         }
        return false;
    }

        public function deletaItem($idItem){
            $sql = "DELETE FROM $this->item  WHERE idItem = :idItem";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":idItem", $idItem);
            return $delete->execute();

        }
        
}
?>