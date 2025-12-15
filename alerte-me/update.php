<?php
$servidor = "localhost:3307";
$usuario = "id17409161_admin";
$senha = "dev235711DEV@";
$database = "id17409161_alerta";

$conexao = mysqli_connect($servidor, $usuario, $senha, $database);

$id = $_POST["id"];
$nome = $_POST["nome"];
$descricao = $_POST["descricao"];
$embarque = $_POST["embarque"];
$desembarque = $_POST["desembarque"];

echo $id;

mysqli_query($conexao, "UPDATE alertas set nome='$nome',embarque='$embarque',desembarque='$desembarque', descricao='$descricao' where id='$id'");
?>