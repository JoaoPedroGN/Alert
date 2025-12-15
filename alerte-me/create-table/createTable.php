<?php

$servidor = "localhost:3307";
$usuario = "id17409161_admin";
$senha = "dev235711DEV@";
$database = "id17409161_alerta";

$conexao = mysqli_connect($servidor, $usuario, $senha, $database);

$tableName = $_POST['tableName'];
$name = $_POST['name'];
$date = $_POST['date'];

$campos = "";
$index = array_keys($_POST);
for($i = 0; $i < count($_POST); $i++){
    $campos .= " ".$_POST[$index[$i]];
}

$userFields = "";

for($i = 1; $i < (count($_POST)); $i++){
    if($index[$i] == array_search($_POST['name'], $_POST) || $index[$i] == array_search($_POST['date'], $_POST)){
        echo $index[$i]." já consta<br>";
    }
    else {
        echo $index[$i]." inserido<br>";
        $userFields .= $_POST[$index[$i]]." varchar(255) not null,";
    }
    echo $index[$i]."-".array_search($_POST[$index[$i]], $_POST)."<br><br>";
}

$query = "CREATE table $tableName (
    $name varchar(255) not null,".$userFields.
    "$date date not null
    )";
echo $query."<br><br>";
mysqli_query($conexao, $query);

print_r($index);
echo '<br>A tabela |'.$tableName."| foi criada com sucesso".$campos;

?>