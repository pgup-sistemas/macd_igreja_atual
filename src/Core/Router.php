<?php

namespace Src\Core;

class Router
{
    private array $routes = [];
    private ?array $config = null;

    public function __construct(?array $config = null)
    {
        $this->config = $config;
    }

    public function get(string $path, callable $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, callable $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    private function getBasePath(): string
    {
        // Usar base_url do config se disponível
        if (!empty($this->config['base_url'])) {
            $parsed = parse_url($this->config['base_url']);
            return $parsed['path'] ?? '';
        }

        // Fallback: detectar do SCRIPT_NAME
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
        $scriptDir = dirname($scriptName);
        
        // Normalizar: remover /public se existir
        $scriptDir = str_replace('/public', '', $scriptDir);
        $scriptDir = rtrim($scriptDir, '/');
        
        if ($scriptDir === '' || $scriptDir === '.' || $scriptDir === '\\') {
            return '';
        }
        
        return '/' . ltrim($scriptDir, '/');
    }

    public function dispatch(string $method, string $uri): void
    {
        $path = parse_url($uri, PHP_URL_PATH);
        
        $scriptDir = $this->getBasePath();
        
        // Normalizar path
        $path = rtrim($path, '/') ?: '/';
        
        // Se o path começa com o scriptDir, removê-lo
        if ($scriptDir && strpos($path, $scriptDir) === 0) {
            $path = substr($path, strlen($scriptDir));
            $path = $path ?: '/';
        }
        
        // Verificar se é um arquivo existente - permitir acesso direto
        $filePath = __DIR__ . '/../../' . ltrim($path, '/');
        if (is_file($filePath)) {
            return; // Deixar o PHP executar o arquivo diretamente
        }
        
        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);
            echo 'Página não encontrada';
            return;
        }

        call_user_func($handler);
    }
}
