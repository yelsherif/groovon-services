<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer classes
require 'phpmailer/src/Exception.php';
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';

// Create a new PHPMailer instance
$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'relay-hosting.secureserver.net'; // GoDaddy SMTP relay
    $mail->SMTPAuth = false;
    $mail->Port = 25;

    // Recipients
    $mail->setFrom('noreply@groovon.com', 'Groovon');
    $mail->addAddress('yasser.elsherif@groovon.com.com', 'Yasser Elsherif');

    // Content
    $mail->isHTML(true);
    $mail->Subject = '🏟 Welcome to the Founders Club for Venues!';
    $mail->Body    = '<h1>Welcome!</h1><p>This is a test email using PHPMailer on GoDaddy.</p>';

    $mail->send();
    echo 'Message has been sent';
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
