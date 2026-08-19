<?php
$hostname = "localhost";
$username = "root";
$password = "";
$database = "exemplo";

$conexao = mysqli_connect($hostname,
$username,$password,$database);
if (!$conexao){ 
    die( "ocorreu um erro na conexao
    com o banco! " .
    mysqli_connect_error());


}
echo "sucesso!";
?>