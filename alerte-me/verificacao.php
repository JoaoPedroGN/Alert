<?php

require_once("PHPMailer/PHPMailer.php");
require_once("PHPMailer/SMTP.php");
require_once("PHPMailer/Exception.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$debug = array(
    "port" => ":3307",
    "subject" => ":TST"
);

$servidor = "localhost".$debug['port'];
$usuario = "id17409161_admin";
$senha = "dev235711DEV@";
$database = "id17409161_alerta";

$conexao = mysqli_connect($servidor,$usuario,$senha,$database);

$query = "SELECT nome, desembarque, descricao from alertas where date(desembarque) = current_date()";

$consulta = mysqli_query($conexao, $query);

$numresultados = mysqli_num_rows($consulta);

if($numresultados > 0){
    $body = '<table><thead><tr><th colspan="2" style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;">Alertas</th></tr></thead><tbody>';
    $altBody = '';
    $alerta = array();
    $i = 0;
    while($alertas = mysqli_fetch_array($consulta)){
        $body .= '  <tr><th style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;"><strong>Item</strong></th><td style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;">'.$alertas['nome'].'</td></tr>
                    <tr><th style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;"><strong>Descrição</strong></th><td style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;">'.str_replace("\r\n", "<br>",$alertas['descricao']).'</td></tr>
                    <tr><th style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;"><strong>data de<br>desembarque</strong></th><td style="border: 1px solid black;padding: 9px 15px;border-radius: .3rem;">'.$alertas['desembarque'].'</td></tr>
                    <tr><td colspan="2" class="br" style="border: none;padding: 0;border-radius: .3rem;height: 11px;"><hr style="width: 50%;"></td></tr>';

        $altBody .= '   Item: '.$alertas['nome'].PHP_EOL.'
                        Descrição: '.$alertas['descricao'].PHP_EOL.'
                        data de desembarque: '.$alertas['desembarque'];
        $alerta[$i] = $alertas;
        $alerta[$i][0] = "<br><strong>".$alerta[$i][0]."</strong>";
        $i++;
    }

    $body .= '</tbody></table><br><br>';

    sendEmail('joaopedro.gomesnunes.7@gmail.com',$alerta[0]["nome"].''.$debug['subject'],$body,$altBody);

}
else{
    sendEmail('joaopedro.gomesnunes.7@gmail.com','Sem resultados'.$debug['subject'],'<strong>Não</strong> houve resultados na consulta ao banco de dados', 'Não houve resultados na consulta ao banco de dados');
}

function sendEmail($addAddress, $subject, $body, $altBody){
    
    $mail = new PHPMailer();

    $mail->CharSet = "UTF-8";
    $mail->SMTPDebug = 0;//SMTP::DEBUG_SERVER;
    $mail->isSMTP();
    $mail->Port = 465;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'alerteme.gerenciamento@gmail.com';
    $mail->Password = 'dev235711DEV';

    $mail->setFrom('alerteme.gerenciamento@gmail.com', 'Alerte-me');
    $mail->addAddress($addAddress);
    //$mail->addAddress('vinicius.nunes@weatherford.com');
    //$mail->addAddress('vinicyusgns@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $body;
    $mail->AltBody = $altBody;

    

    if($mail->send()){
        echo 'email enviado com sucesso para: '.$addAddress;
    }
    else {
        echo 'email nao enviado';
    }
}

?>