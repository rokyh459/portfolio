<?php
use PHPMailer\PHPMailer\PHPMailer;

function deliver(array $config, string $reply, string $message): bool
{
    try {
        require_once __DIR__.'/vendor/autoload.php';
        $smtp = $config['smtp'];
        $mail = new PHPMailer(true);
        if ($smtp['host'] !== '') {
            $mail->isSMTP();
            $mail->Host = $smtp['host'];
            $mail->Port = $smtp['port'];
            $mail->Timeout = 12;
            $mail->SMTPSecure = $smtp['encryption'];
            $mail->SMTPAuth = $smtp['username'] !== '' || $smtp['password'] !== '';
            if ($mail->SMTPAuth && !in_array($mail->SMTPSecure, ['tls','ssl'], true)) return false;
            $mail->Username = $smtp['username'];
            $mail->Password = $smtp['password'];
        }
        $mail->CharSet = 'UTF-8';
        $sender = $config['sender'] ?: ($smtp['username'] ?: 'website@rokbyte.com');
        $mail->setFrom($sender, $config['name']);
        $mail->addAddress($config['personal_email'] ?: $config['email']);
        $mail->addReplyTo($reply);
        $mail->Subject = $config['subject'];
        $mail->Body = $message;
        $mail->Encoding = 'base64';
        return $mail->send();
    } catch (Throwable $exception) {
        error_log('RokByte: inquiry delivery failed. Check the mail transport settings.');
        return false;
    }
}
