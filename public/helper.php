<?php
// E-mail notifications. SMTP credentials come from config.php; when they are
// not configured, notifications are skipped instead of failing the request.
require_once dirname(__DIR__) . '/vendor/autoload.php';
require_once dirname(__DIR__) . '/config.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Append a demonstration notification to a local log (never contacts the address).
// The log lives outside the document root by default so it cannot be downloaded
// over HTTP. Only the receiver's name and status are recorded, not the address.
function logNotification($receiver_name, $receiver_mail, $status, $sender_name, $location, $shippedTime)
{
    global $notificationLogPath;
    $path = !empty($notificationLogPath) ? $notificationLogPath : dirname(__DIR__) . '/chronopost-notifications.log';
    $line = sprintf(
        "[%s] to=%s sender=%s location=%s status=%s shipped=%s\n",
        date('Y-m-d H:i:s'),
        $receiver_name,
        $sender_name,
        $location,
        $status,
        $shippedTime
    );
    @file_put_contents($path, $line, FILE_APPEND | LOCK_EX);
}

function sendMail($receiver_name, $receiver_mail, $status, $sender_name, $location, $shippedTime)
{
    if (empty($smtpHost) || empty($smtpUser) || empty($smtpPass)) {
        // E-mail disabled (the default): record the notification locally instead.
        logNotification($receiver_name, $receiver_mail, $status, $sender_name, $location, $shippedTime);
        return false;
    }
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = $smtpHost;
        $mail->SMTPAuth = true;
        $mail->Username = $smtpUser;
        $mail->Password = $smtpPass;
        $mail->SMTPSecure = 'tls';
        $mail->Port = $smtpPort;

        $mail->setFrom($smtpUser, 'Chronopost');
        $mail->addAddress($receiver_mail, $receiver_name);
        $mail->isHTML(true);

        $mail->Subject = 'Chronopost parcel update: ' . $status;
        $mail->Body = '<p>Dear ' . htmlspecialchars($receiver_name) . ',</p>'
            . '<p>Your parcel from ' . htmlspecialchars($sender_name) . ' is at <b>' . htmlspecialchars($location) . '</b>.</p>'
            . '<p>Status: <b>' . htmlspecialchars($status) . '</b> (updated ' . htmlspecialchars($shippedTime) . ')</p>'
            . '<p>Chronopost</p>';

        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}
