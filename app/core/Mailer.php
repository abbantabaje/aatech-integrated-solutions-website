<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Simple mailer supporting PHP mail() or a basic SMTP client.
 */
final class Mailer
{
    public static function send(string $to, string $subject, string $htmlBody, ?string $replyTo = null): bool
    {
        if (MAIL_TRANSPORT === 'smtp' && SMTP_HOST !== '') {
            return self::sendSmtp($to, $subject, $htmlBody, $replyTo);
        }
        return self::sendMail($to, $subject, $htmlBody, $replyTo);
    }

    private static function headers(?string $replyTo): array
    {
        $fromName = '=?UTF-8?B?' . base64_encode(MAIL_FROM_NAME) . '?=';
        $headers  = [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . $fromName . ' <' . MAIL_FROM . '>',
        ];
        if ($replyTo) {
            $headers[] = 'Reply-To: ' . $replyTo;
        }
        return $headers;
    }

    private static function sendMail(string $to, string $subject, string $htmlBody, ?string $replyTo): bool
    {
        $subjectEncoded = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $headers = implode("\r\n", self::headers($replyTo));

        return @mail($to, $subjectEncoded, $htmlBody, $headers);
    }

    private static function sendSmtp(string $to, string $subject, string $htmlBody, ?string $replyTo): bool
    {
        $host   = SMTP_HOST;
        $port   = SMTP_PORT;
        $secure = strtolower(SMTP_SECURE);
        $prefix = ($secure === 'ssl') ? 'ssl://' : '';

        $socket = @stream_socket_client($prefix . $host . ':' . $port, $errno, $errstr, 15);
        if (!$socket) {
            return false;
        }

        $read = static function () use ($socket): string {
            $data = '';
            while ($line = fgets($socket, 515)) {
                $data .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            return $data;
        };
        $write = static function (string $cmd) use ($socket): void {
            fwrite($socket, $cmd . "\r\n");
        };

        $read();
        $write('EHLO ' . (parse_url(APP_URL, PHP_URL_HOST) ?: 'localhost'));
        $read();

        if ($secure === 'tls') {
            $write('STARTTLS');
            $read();
            if (!@stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                fclose($socket);
                return false;
            }
            $write('EHLO ' . (parse_url(APP_URL, PHP_URL_HOST) ?: 'localhost'));
            $read();
        }

        if (SMTP_USER !== '') {
            $write('AUTH LOGIN');
            $read();
            $write(base64_encode(SMTP_USER));
            $read();
            $write(base64_encode(SMTP_PASS));
            $read();
        }

        $write('MAIL FROM:<' . MAIL_FROM . '>');
        $read();
        $write('RCPT TO:<' . $to . '>');
        $read();
        $write('DATA');
        $read();

        $subjectEncoded = '=?UTF-8?B?' . base64_encode($subject) . '?=';
        $body  = implode("\r\n", self::headers($replyTo)) . "\r\n";
        $body .= 'To: <' . $to . ">\r\n";
        $body .= 'Subject: ' . $subjectEncoded . "\r\n\r\n";
        $body .= $htmlBody . "\r\n.";

        fwrite($socket, $body . "\r\n");
        $read();
        $write('QUIT');
        fclose($socket);
        return true;
    }
}
