<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'phpmailer/PHPMailer/src/Exception.php';
require 'phpmailer/PHPMailer/src/PHPMailer.php';
require 'phpmailer/PHPMailer/src/SMTP.php';
require 'config.php';

function createMailer(): PHPMailer
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USERNAME;
    $mail->Password = SMTP_PASSWORD;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port = SMTP_PORT;
    return $mail;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $message = htmlspecialchars($_POST['message']);

    // Validate form data
    if (empty($name) || empty($email) || empty($message) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Handle invalid data, maybe redirect back with an error
        header("Location: index.html?status=error");
        exit;
    }

    $destino = "dekopuertas@gmail.com";

    // Email to site owner
    $mail_to_owner = createMailer();
    try {
        //Recipients
        $mail_to_owner->setFrom($email, $name);
        $mail_to_owner->addAddress($destino, 'Dekopuertas');
        $mail_to_owner->addReplyTo($email, $name);

        // Content
        $mail_to_owner->isHTML(false);
        $mail_to_owner->Subject = 'New contact from your website';
        $mail_to_owner->Body = "Name: $name\nEmail: $email\n\nMessage:\n$message";

        $mail_to_owner->send();
    } catch (Exception $e) {
        // Log error or handle it
        // For now, we'll just redirect to an error page
        header("Location: index.html?status=mail_error");
        exit;
    }

    // Confirmation email to user
    $mail_to_user = createMailer();
    try {
        //Recipients
        $mail_to_user->setFrom($destino, 'Dekopuertas');
        $mail_to_user->addAddress($email, $name);

        // Content
        $mail_to_user->isHTML(true);
        $mail_to_user->Subject = 'Thank you for contacting us';
        $mail_to_user->Body = "Hello $name,<br><br>Thank you for your message. We will get back to you shortly.<br><br>Best regards,<br>Dekopuertas Team";
        $mail_to_user->AltBody = "Hello $name,\n\nThank you for your message. We will get back to you shortly.\n\nBest regards,\nDekopuertas Team";

        $mail_to_user->send();
    } catch (Exception $e) {
        // Log error or handle it
        // Even if the confirmation fails, the main email was sent.
    }

    header("Location: index.html?status=success");
} else {
    header("Location: index.html");
}
?>