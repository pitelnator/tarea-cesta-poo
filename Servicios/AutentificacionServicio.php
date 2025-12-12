<?php
declare(strict_types=1);

require_once __DIR__ . '/../ClasesBasicas/Usuario.php';

class AutentificacionServicio {
    // Credenciales fijas
    private const USER_VALID = 'Mika@gmail.com';
    private const PASS_VALID = 'Mika123';

    private const SESSION_KEY = 'usuario_obj';
    private const COOKIE_EMAIL = 'email';

    public function login(string $email, string $password, bool $recordar = true): bool {
        $email = trim($email);
        $password = trim($password);

        if ($email === '' || $password === '') return false;

        if ($email === self::USER_VALID && $password === self::PASS_VALID) {
            $usuario = new Usuario($email);
            $_SESSION[self::SESSION_KEY] = serialize($usuario);
            if ($recordar) {
                setcookie(self::COOKIE_EMAIL, $email, time() + 3600, '/');
            }
            return true;
        }

        return false;
    }

    public function logout(): void {
        session_destroy();
    }

    public function usuarioActual(): ?Usuario {
        if (!isset($_SESSION[self::SESSION_KEY])) return null;
        $s = $_SESSION[self::SESSION_KEY];
        if (!is_string($s)) return null;
        $obj = @unserialize($s);
        if ($obj instanceof Usuario) return $obj;
        return null;
    }

    public function getEmailCookie(): string {
        return $_COOKIE[self::COOKIE_EMAIL] ?? '';
    }
}
