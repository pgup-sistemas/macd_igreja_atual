<?php

namespace Src\Core;

class Controller
{
    protected array $config;

    public function __construct(array $config)
    {
        $this->config = $config;
    }

    protected function view(string $template, array $data = []): void
    {
        extract($data);
        $viewFile = __DIR__ . '/../Views/' . $template . '.php';
        $layoutFile = __DIR__ . '/../Views/layout.php';

        if (!file_exists($viewFile)) {
            http_response_code(404);
            echo 'View não encontrada';
            return;
        }

        // Disponibiliza token CSRF para todas as views
        $csrf_token = $this->csrfToken();

        include $layoutFile;
    }

    /**
     * Gera/retorna token CSRF armazenado na sessão
     */
    protected function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Verifica token CSRF enviado no POST ou cabeçalho X-CSRF-Token
     */
    protected function verifyCsrfToken(): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return !empty($token) && hash_equals($_SESSION['csrf_token'] ?? '', $token);
    }

    protected function getBasePath(): string
    {
        // Usar base_url do config se disponível
        if (!empty($this->config['base_url'])) {
            $parsed = parse_url($this->config['base_url']);
            return $parsed['path'] ?? '';
        }

        // Fallback: detectar do SCRIPT_NAME
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $scriptDir = dirname($scriptName);
        
        // Normalizar: remover /public se existir (pasta foi removida)
        $scriptDir = str_replace('/public', '', $scriptDir);
        $scriptDir = rtrim($scriptDir, '/');
        
        if ($scriptDir === '' || $scriptDir === '.' || $scriptDir === '\\') {
            return '';
        }
        
        return '/' . ltrim($scriptDir, '/');
    }
    
    protected function redirect(string $path): void
    {
        // Se o caminho já começa com http, usar diretamente
        if (strpos($path, 'http') === 0) {
            header('Location: ' . $path);
            exit;
        }
        
        $basePath = $this->getBasePath();
        
        // Garantir que o path começa com /
        $path = '/' . ltrim($path, '/');
        
        // Se temos um basePath e o path não começa com ele, adicionar
        if ($basePath && strpos($path, $basePath) !== 0) {
            $path = $basePath . $path;
        }
        
        header('Location: ' . $path);
        exit;
    }
}
