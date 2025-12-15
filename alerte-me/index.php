<?php

$servidor = "localhost:3307";
$usuario = "id17409161_admin";
$senha = "dev235711DEV@";
$database = "id17409161_alerta";

$conexao = mysqli_connect($servidor, $usuario, $senha, $database);
?>

<!DOCTYPE html>
<html lang="pt-br" 
    style="
        --bgcolor: gold;
        --defaultGradient: linear-gradient(135deg, #ffa500, #ff3c00);
        --defaultBGColor: #2c2c2c;
        --defaultColor: #FFFFFF;
        --defaultElementBGColor: #424242;
        --defaultSubElementBGColor: #6d6d6d;
        --done: linear-gradient(135deg, #00a300, #007500);
        --caution: linear-gradient(135deg, #ffd700, #d4ae00);
        --danger: linear-gradient(135deg, #ca2323, #992323);
    ">
    <head>
        <meta charset="UTF-8">
        <title>@lerte.me</title>
        <link rel="stylesheet" href="reset.css">
        <link rel="stylesheet" href="base.css">
        <link rel="stylesheet" href="style.css">
    </head>
    <body onload="auto(),novoAlerta()">
        <!--<div class="search">
            <div class="text"><input type="text" name="searchText" placeholder="Search"></div>
            <button type="submit">O</button>
        </div>
        <a href="create-table/create-table.php">Tabela</a>-->
        <label class="invertColorContainer">
            <input id="invertColor" type="checkbox" value="black" onchange="invertColor()">
        </label>
        <aside>
            <nav>
                <ul>
                    <li><a  href="create-table/create-table.php">Tables</a></li>
                    <li class="current"><a href="login/index.php">Account</a></li>
                    <li><a href="#">Settings</a></li>
                </ul>
            </nav>
        </aside>
        <main>
            <div class="alertas" id="alertas">

            <?php
                $query = "SELECT * from alertas";
                
                $consulta = mysqli_query($conexao, $query);
                $formNum = 1;
                while($linhas = mysqli_fetch_array($consulta)){

                    echo "<form id='alerta".$linhas['id']."' method='POST'><fieldset><div data-status='done' id='statusInfo' class='statusInfo'><div class='statusColor' style='background-color: green;'></div><div class='status'>Alerta salvo!</div></div><input type='text' placeholder='Nome' name='nome' required value='".$linhas['nome']."'><label class='descContainer'><input id='alerta".$linhas['id']."ck' class='descToggle' type='checkbox' onchange='openDesc(this.id)'><div class='desc'><div><textarea name='descricao' maxlength='180' placeholder='brief description of 180 characters'>".$linhas['descricao']."</textarea></div></div><div class='descBtn'><p>Description</p></div></label><input type='date' name='embarque' required value='".$linhas['embarque']."'><input type='date' name ='desembarque' min='+date+' required value='".$linhas['desembarque']."'><div class='actions'><button id='alerta".$linhas['id']."submit' class='done' type='button' onclick='send(this.id)' disabled>V</button><div class='caution'><div class='cautionBtns'><button class='reset' type='reset'>O</button><div class='deleteContainer'><div class='sure'><nobr>sure</nobr></div><button class='delete' type='button' onclick='excluirAlerta()'>X</button></div></div><div class='pivot'></div></div></div></fieldset></form>";
                    $formNum = $linhas['id']+1;
                }
            ?>

            </div>
            <div class="createTask">
                <div class="newTask"><nobr>new task</nobr></div>
                <button type="button" id="newTaskbtn" onclick="novoAlerta()"></button>
            </div>
        </main>
        <footer>
            Joao Pedro Gomes Nunes &copy;
        </footer>

        <div id="response"></div>
        <script src="jquery-3.6.0.js"></script>
        <script>
            var formNum = <?php echo $formNum;?>;
            function novoAlerta() {
                var date = minDate();
                var form = document.createElement("form");
                form.setAttribute('id', 'alerta'+formNum+'');
                form.setAttribute('method', 'POST');

                form.innerHTML = '<fieldset><div data-status="insert" id="statusInfo" class="statusInfo"><div class="statusColor" style="background-color: gold;"></div><div class="status">Não salvo</div></div><input type="text" placeholder="Nome" required name="nome"><label class="descContainer"><input id="alerta'+formNum+'ck" class="descToggle" type="checkbox" onchange="openDesc(this.id)"><div class="desc"><div><textarea name="descricao" maxlength="180" placeholder="brief description of 180 characters"></textarea></div></div><div class="descBtn"><p>Description</p></div></label><input type="date" name="embarque" required><input type="date" name ="desembarque" min="'+date+'" required><div class="actions"><button id="alerta'+formNum+'submit" class="done" type="button" onclick="send(this.id)">V</button><div class="caution"><div class="cautionBtns"><button class="reset" type="reset">O</button><div class="deleteContainer"><div class="sure"><nobr>sure</nobr></div><button class="delete" type="button" onclick="excluirAlerta()">X</button></div></div><div class="pivot"></div></div></div></fieldset>'
                form.style.display = "none";
                document.getElementById("alertas").append(form);
                $(form).slideDown();
                formNum++;
            }
        </script>

        <script src="script.js"></script>
    </body>
</html>