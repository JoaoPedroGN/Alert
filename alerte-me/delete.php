<?php
$servidor = "localhost:3307";
$usuario = "id17409161_admin";
$senha = "dev235711DEV@";
$database = "id17409161_alerta";

$conexao = mysqli_connect($servidor, $usuario, $senha, $database);

$id= $_POST["id"];

mysqli_query($conexao, "DELETE from alertas where id = $id");
?>