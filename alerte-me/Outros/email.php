<?php

echo '<head>
<meta charset="UTF-8">
<title>Datas</title>
<link rel="stylesheet" href="reset.css">
<link rel="stylesheet" href="style.css">
</head>';

$servidor = "localhost:3307";
$usuario = "id17409161_admin";
$senha = "dev235711DEV@";
$database = "id17409161_alerta";

$conexao = mysqli_connect($servidor, $usuario, $senha, $database);

$nome = $_POST["nome"];
$embarque = $_POST["embarque"];
$desembarque = $_POST["desembarque"];

mysqli_query($conexao, 'INSERT into alertas(nome,embarque,desembarque) values("'.$nome.'","'.$embarque.'","'.$desembarque.'")');

echo '<body>
<header>
    <nav>

    </nav>
</header>
<main>
    <aside>
        <nav>
            <ul>
                <li id="ativo"><a href="index.html">Início</a></li>
                <li><a href="#">Perfil</a></li>
                <li><a href="http://localhost:8000/">Configurações</a></li>
            </ul>
        </nav>
    </aside>
    <div class="alertas">';

    $consulta = mysqli_query($conexao, "SELECT * from alertas");
    
    while($alertas = mysqli_fetch_array($consulta)){
        echo '<form id="'.$alertas['id'].'" action="email.php" method="POST" autocomplete="off">
            <fieldset>
                <input required autocomplete="off" placeholder="Nome" name="nome" value="'.$alertas['nome'].'">
                <button type="button">OBS</button>
                <input type="date" name="embarque" value="'.$alertas['embarque'].'">
                <input type="date" name ="desembarque" value="'.$alertas['desembarque'].'">
                <div>
                    <button id="done" type="submit">V</button>
                    <button id="cancel" type="button">X</button>
                </div>
            </fieldset>
        </form>';
    }
            
    echo'<button>+</button>
    </div>
</main>
<footer>
    João Pedro Gomes Nunes &copy; 2021
</footer>
</body>';

?>