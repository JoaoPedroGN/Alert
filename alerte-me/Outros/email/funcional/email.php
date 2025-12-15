<?php

require_once("PHPMailer/src/PHPMailer.php");
require_once("PHPMailer/src/SMTP.php");
require_once("PHPMailer/src/Exception.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer();

try {

    $mail->SMTPDebug = 0;//SMTP::DEBUG_SERVER;
    $mail->isSMTP();
    $mail->Port = 465;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'joaopedro.gomesnunes.7@gmail.com';
    $mail->Password = 'jpgn235711JPGN';

    $mail->setFrom('joaopedro.gomesnunes.7@gmail.com', 'Joao Pedro');
    $mail->addAddress('joaopedro.gomesnunes.7@gmail.com');
    //$mail->addAddress('vinicyusgns@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = 'Teste envio de email 01';
    $mail->Body = 'teste de mensagem de <strong>E-mail</strong>';
    $mail->AltBody = 'teste de mensagem de E-mail';

    if($mail->send()){
        echo 'email enviado com sucesso';
    }
    else {
        echo 'email nao enviado';
    }

} catch (Exception $e) {
    echo "erro ao enviar mensagem: {$mail->ErrorInfo}";
}

?>