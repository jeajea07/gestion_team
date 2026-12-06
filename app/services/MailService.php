<?php
class MailService
{
    public static function send($to, $subject, $body)
    {
        $file = Flight::get('config')['mail_log'];
        $line = '[' . date('Y-m-d H:i:s') . '] A : ' . $to . ' | ' . $subject . "\n" . $body . "\n\n";
        file_put_contents($file, $line, FILE_APPEND);
    }
}
