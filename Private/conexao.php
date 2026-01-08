<?php
$server = "localhost";
$user = "root";
$pass = "";
$banco = "db_loja_virtual";
try { 
 $conexao = new PDO("mysql:host=$server;dbname=$banco", $user, $pass);
} catch (PDOException $erro){
 echo "Erro na conexão ". $erro->getMessage();
}
?>