<?php
namespace App\Core;

class Mailer {
    /**
     * Envía un correo HTML. Usa SMTP si está configurado en .env; si no,
     * cae al mail() de PHP. Devuelve true solo si el envío tuvo éxito.
     */
    public static function send(string $to, string $subject, string $htmlBody): bool {
        $env = self::loadEnv();

        $host     = trim((string)($env['SMTP_HOST'] ?? ''));
        $from     = trim((string)($env['EMAIL_FROM'] ?? ''));
        $fromName = trim((string)($env['EMAIL_FROM_NAME'] ?? 'Educación Financiera'));

        if ($from === '') {
            $domain = preg_replace('/^www\./', '', (string)($_SERVER['HTTP_HOST'] ?? 'localhost'));
            $from = 'no-reply@' . ($domain !== '' ? $domain : 'localhost');
        }

        if ($host !== '') {
            try {
                return self::sendSmtp($env, $to, $subject, $htmlBody, $from, $fromName);
            } catch (\Throwable $e) {
                Logger::warning('Envío por SMTP falló, se intentará mail()', [
                    'error' => $e->getMessage(),
                    'to'    => $to,
                ]);
            }
        }

        return self::sendMail($to, $subject, $htmlBody, $from, $fromName);
    }

    private static function loadEnv(): array {
        $envFile = dirname(__DIR__, 2) . '/.env';
        if (!is_file($envFile)) {
            return [];
        }
        $env = parse_ini_file($envFile);
        return is_array($env) ? $env : [];
    }

    private static function sendMail(string $to, string $subject, string $body, string $from, string $fromName): bool {
        $headers = implode("\r\n", [
            'MIME-Version: 1.0',
            'Content-Type: text/html; charset=UTF-8',
            'From: ' . self::encodeHeader($fromName) . ' <' . $from . '>',
        ]);

        $ok = @mail($to, self::encodeHeader($subject), $body, $headers);
        if (!$ok) {
            Logger::warning('No se pudo enviar el correo con mail()', ['to' => $to]);
        }
        return $ok;
    }

    private static function sendSmtp(array $env, string $to, string $subject, string $body, string $from, string $fromName): bool {
        $host = trim((string)($env['SMTP_HOST'] ?? ''));
        $port = (int)($env['SMTP_PORT'] ?? 587);
        $user = (string)($env['SMTP_USER'] ?? '');
        $pass = (string)($env['SMTP_PASSWORD'] ?? '');
        $enc  = strtolower(trim((string)($env['SMTP_ENCRYPTION'] ?? 'tls')));

        $remote = ($enc === 'ssl' ? 'ssl://' : '') . $host . ':' . $port;
        $context = stream_context_create([
            'ssl' => ['verify_peer' => true, 'verify_peer_name' => true],
        ]);

        $fp = @stream_socket_client($remote, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $context);
        if (!$fp) {
            throw new \RuntimeException("Conexión SMTP falló: {$errstr} ({$errno})");
        }
        stream_set_timeout($fp, 15);

        try {
            self::readResponse($fp, [220]);
            self::command($fp, 'EHLO ' . self::ehloDomain(), [250]);

            if ($enc === 'tls') {
                self::command($fp, 'STARTTLS', [220]);
                if (!stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                    throw new \RuntimeException('No se pudo iniciar TLS en la conexión SMTP');
                }
                self::command($fp, 'EHLO ' . self::ehloDomain(), [250]);
            }

            if ($user !== '') {
                self::command($fp, 'AUTH LOGIN', [334]);
                self::command($fp, base64_encode($user), [334]);
                self::command($fp, base64_encode($pass), [235]);
            }

            self::command($fp, 'MAIL FROM:<' . $from . '>', [250]);
            self::command($fp, 'RCPT TO:<' . $to . '>', [250, 251]);
            self::command($fp, 'DATA', [354]);

            $data = 'From: ' . self::encodeHeader($fromName) . ' <' . $from . ">\r\n"
                . 'To: <' . $to . ">\r\n"
                . 'Subject: ' . self::encodeHeader($subject) . "\r\n"
                . "MIME-Version: 1.0\r\n"
                . "Content-Type: text/html; charset=UTF-8\r\n"
                . 'Date: ' . date('r') . "\r\n"
                . "\r\n"
                . $body . "\r\n.";

            self::command($fp, $data, [250]);
            self::command($fp, 'QUIT', [221]);

            return true;
        } finally {
            @fclose($fp);
        }
    }

    private static function command($fp, string $command, array $expected): string {
        if (fwrite($fp, $command . "\r\n") === false) {
            throw new \RuntimeException('No se pudo escribir en la conexión SMTP');
        }
        return self::readResponse($fp, $expected);
    }

    private static function readResponse($fp, array $expected): string {
        $response = '';
        while (($line = fgets($fp, 515)) !== false) {
            $response .= $line;
            if (strlen($line) >= 4 && $line[3] === ' ') {
                break;
            }
        }

        $code = (int)substr($response, 0, 3);
        if (!in_array($code, $expected, true)) {
            throw new \RuntimeException('Respuesta SMTP inesperada: ' . trim($response));
        }

        return $response;
    }

    private static function ehloDomain(): string {
        $host = gethostname();
        return $host ?: 'localhost';
    }

    private static function encodeHeader(string $value): string {
        return '=?UTF-8?B?' . base64_encode($value) . '?=';
    }
}
