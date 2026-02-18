<?php

namespace Src\Core;

use Src\Models\User;

class Auth
{
    private array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
        if (session_status() !== PHP_SESSION_ACTIVE) {
            $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'domain' => $_SERVER['HTTP_HOST'] ?? '',
                'secure' => $secure,
                'httponly' => true,
                'samesite' => 'Lax'
            ]);
            session_start();
        }
    }

    public function user(): ?array
    {
        return $_SESSION[$this->config['auth']['session_key']] ?? null;
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function attempt(string $email, string $password, User $userModel): bool
    {
        $user = $userModel->findByEmail($email);
        if ($user && $user['ativo'] && password_verify($password, $user['senha'])) {
            if (session_status() !== PHP_SESSION_ACTIVE) {
                session_start();
            }
            // Prevenir session fixation
            session_regenerate_id(true);

            $_SESSION[$this->config['auth']['session_key']] = [
                'id' => $user['id'],
                'nome' => $user['nome'],
                'perfil' => $user['perfil'],
                'mostrar_onboarding' => $user['mostrar_onboarding'] ?? 1,
                'onboarding_completo' => $user['onboarding_completo'] ?? 0,
            ];
            return true;
        }
        return false;
    }

    public function logout(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        unset($_SESSION[$this->config['auth']['session_key']]);
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
    }
}

