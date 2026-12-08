<?php
namespace App\Core;

class Session {
    private static bool $started = false;

    public static function start(): void {
        if (self::$started || session_status() === PHP_SESSION_ACTIVE) {
            self::$started = true;
            return;
        }

        $isSecure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443);

        if (!headers_sent()) {
            session_set_cookie_params([
                'lifetime' => 86400, // 24 horas
                'path'     => '/',
                'domain'   => '',
                'secure'   => $isSecure,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }
        self::$started = session_status() === PHP_SESSION_ACTIVE;
    }

    public static function get(string $key, mixed $default = null): mixed {
        self::start();
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void {
        self::start();
        $_SESSION[$key] = $value;
    }

    public static function has(string $key): bool {
        self::start();
        return isset($_SESSION[$key]);
    }

    public static function remove(string $key): void {
        self::start();
        unset($_SESSION[$key]);
    }

    public static function regenerateId(bool $deleteOldSession = true): bool {
        self::start();
        return session_regenerate_id($deleteOldSession);
    }

    public static function destroy(): void {
        self::start();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires'  => time() - 3600,
                    'path'     => $params['path'],
                    'domain'   => $params['domain'],
                    'secure'   => $params['secure'],
                    'httponly' => $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax'
                ]
            );
        }

        session_destroy();
        self::$started = false;
    }

    public static function userId(): ?int {
        return self::get('usuario_id');
    }

    public static function isLoggedIn(): bool {
        return self::userId() !== null;
    }

    public static function role(): string {
        return (string) self::get('rol', 'estudiante');
    }

    public static function isAdmin(): bool {
        return self::role() === 'admin';
    }

    public static function user(): ?array {
        if (!self::isLoggedIn()) {
            return null;
        }

        return [
            'id'    => self::get('usuario_id'),
            'name'  => self::get('nombre'),
            'email' => self::get('email'),
            'rol'   => self::role(),
        ];
    }
}
