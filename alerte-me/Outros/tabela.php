<html>
    <head>
        <title>Estilo tabela</title>
        <style>
            th, td{
                border: 1px solid black;
    padding: 9px 15px;
    border-radius: .3rem;
            }
            .br {
                border: none;
    height: 11px;
    padding: 0;
            }
        </style>
    </head>
    <body>
        <?php

            require_once("PHPMailer/PHPMailer.php");
            require_once("PHPMailer/SMTP.php");
            require_once("PHPMailer/Exception.php");

            use PHPMailer\PHPMailer\PHPMailer;
            use PHPMailer\PHPMailer\SMTP;
            use PHPMailer\PHPMailer\Exception;

            $servidor = "localhost:3307";
            $usuario = "id17409161_admin";
            $senha = "dev235711DEV@";
            $database = "id17409161_alerta";

            $conexao = mysqli_connect($servidor,$usuario,$senha,$database);

            $query = "SELECT nome, desembarque, descricao from alertas where date(desembarque) = current_date()";

            $consulta = mysqli_query($conexao, $query);

            $numresultados = mysqli_num_rows($consulta);

            echo '<table><thead><tr><th colspan="2" style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;">Alertas</th></tr></thead><tbody>';
            $alerta = array();
            while($alertas = mysqli_fetch_array($consulta)){
                echo '
                <tr><th style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;min-width: 200px;"><strong>Item</strong></th>                      <td style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;">'.$alertas['nome'].'</td></tr>
                <tr><th style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;min-width: 200px;"><strong>Descrição</strong></th>                 <td style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;">'.str_replace("\r\n", "<br>",$alertas['descricao']).'</td></tr>
                <tr><th style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;min-width: 200px;"><strong>data de<br>desembarque</strong></th>    <td style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;">'.$alertas['desembarque'].'</td></tr>
                <tr><td colspan="2" class="br" style="border: none;padding: 0;border-radius: .3rem;height: 11px;"><hr style="width: 50%;"></td></tr>';

                

            }
            echo '</tbody></table>';
        ?>           
    </body>
</html>