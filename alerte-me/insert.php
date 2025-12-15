<?php
$servidor = "localhost:3307";
$usuario = "id17409161_admin";
$senha = "dev235711DEV@";
$database = "id17409161_alerta";

$conexao = mysqli_connect($servidor, $usuario, $senha, $database);

$nome = $_POST["nome"];
$descricao = $_POST["descricao"];
$embarque = $_POST["embarque"];
$desembarque = $_POST["desembarque"];

mysqli_query($conexao, "INSERT into alertas(nome,embarque,desembarque, descricao) values('$nome','$embarque','$desembarque','$descricao')");
?>