<?php ?>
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
        <title>Alerte-me - criação de tabela</title>
        <link rel="stylesheet" href="../reset.css">
        <link rel="stylesheet" href="../base.css">
        <link rel="stylesheet" href="create-table.css">
    </head>
    <body>
        <aside>
            <nav>
                <ul>
                    <li class="current">Tables</li>
                    <li><a href="#">Account</a></li>
                    <li><a href="#">Settings</a></li>
                </ul>
            </nav>
        </aside>
        <main>
            <form id="table" method="POST">
                <div class="inputs">
                    <label>Table name *<input name="tableName" type="text" placeholder="enter a name"></label>
                    <label>e-mail for sending *<input name="email" type="email" placeholder="contact@email.com"></label>
                </div>
                
                <fieldset>
                <legend>Fields</legend>
                <div id="createFields" onmouseout='this.children[1].children[0].innerHTML = "";this.children[0].style.display = "none";'>
                    <div id="active" data-target="">
                        <button type="button" id="addBefore" onclick="addBeforeCol()"></button>
                        <button type="button" id="delete" onclick="deleteCol()"></button>
                        <button type="button" id="addAfter" onclick="addAfterCol()" alt="adicionar a direita"></button>
                    </div>

                    <table id="fields">
                        <colgroup></colgroup>
                        <thead>
                            <tr>
                                <th><input type="text" name="name" value="Name" readonly></th>
                                <th><input type="text" name="date" value="Date" readonly></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td></td><td></td></tr>
                            <tr><td></td><td></td></tr>
                            <tr><td></td><td></td></tr>
                        </tbody>
                    </table>
                </div>
                </fieldset>

                <button type="button" onclick="createTable()">Create</button>
            </form>
        </main>
        <footer>
            Joao Pedro Gomes Nunes &copy;
        </footer>
        <div id="debug"></div>
        <script src="../jquery-3.6.0.js"></script>
        <script src="create-table.js"></script>
    </body>
</html>