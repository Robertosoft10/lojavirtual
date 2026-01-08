<?php
include_once __DIR__. '/../private/classConexao.php';

class Anuncio{
    private $conexao;
    private $anuncios = "tb_anuncios";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConexaoDb();
    }
    public function salvarAnuncio($mensagem, $anuncio, $imagemSite, $desconto, $dataAnuncio){
        if(isset($_FILES['imagemSite'])){
           $extensao = strtolower(substr($_FILES['imagemSite']['name'], -4));
           $imagemSite = sha1(time()) . $extensao;
           $diretorio = "../Imagens/anuncios/";
           move_uploaded_file($_FILES['imagemSite']['tmp_name'], $diretorio.$imagemSite);
      
    $sql = "INSERT INTO $this->anuncios(mensagem, anuncio, imagemSite,  desconto, dataAnuncio)VALUES(:mensagem, :anuncio, :imagemSite, :desconto, :dataAnuncio)";
    $salvar = $this->conexao->prepare($sql);
    $salvar->bindParam(":mensagem", $mensagem);
    $salvar->bindParam(":anuncio", $anuncio);
    $salvar->bindParam(":imagemSite", $imagemSite);
    $salvar->bindParam(":desconto", $desconto);
    $salvar->bindParam(":dataAnuncio", $dataAnuncio);
     if($salvar->execute()){
        return true;
     }
    return false;
}
}

    public function listaAnuncios(){
        $sql = "SELECT * FROM $this->anuncios";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }

    public function atualizaFotoAnuncio($idAnuncio, $imagemSite){
        if(isset($_FILES['imagemSite'])){
           $extensao = strtolower(substr($_FILES['imagemSite']['name'], -4));
           $imagemSite = sha1(time()) . $extensao;
           $diretorio = "../Imagens/anuncios/";
           move_uploaded_file($_FILES['imagemSite']['tmp_name'], $diretorio.$imagemSite);
        $sql = "UPDATE $this->anuncios SET imagemSite=:imagemSite WHERE idAnuncio = :idAnuncio";
        $atualiza = $this->conexao->prepare($sql);
        $atualiza->bindParam(":idAnuncio", $idAnuncio);
        $atualiza->bindParam(":imagemSite", $imagemSite);

         if($atualiza->execute()){
            return true;
         }
        return false;
        }
    }
    public function atualizaAnuncio($idAnuncio, $mensagem, $anuncio, $desconto){
    
        $sql = "UPDATE $this->anuncios SET mensagem=:mensagem, anuncio=:anuncio, desconto=:desconto WHERE idAnuncio = :idAnuncio";
        $atualiza = $this->conexao->prepare($sql);
        $atualiza->bindParam(":idAnuncio", $idAnuncio);
        $atualiza->bindParam(":mensagem", $mensagem);
        $atualiza->bindParam(":anuncio", $anuncio);
         $atualiza->bindParam(":desconto", $desconto);

         if($atualiza->execute()){
            return true;
         }
        return false;
    }

        public function deletaAnuncio($idAnuncio){
            $sql = "DELETE FROM $this->anuncios  WHERE idAnuncio = :idAnuncio";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":idAnuncio", $idAnuncio);
            return $delete->execute();

        }
        
}
?>