<?php
/**
 * Debug: Verificar se email existe no banco
 */

require_once __DIR__ . '/../config/config.php';

$config = require __DIR__ . '/../config/config.php';
if (empty($config['debug'])) {
    http_response_code(403);
    die('Acesso proibido. Este script de debug está desabilitado em produção.');
}

try {
    $db = new PDO(
        "mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset={$config['db']['charset']}",
        $config['db']['username'],
        $config['db']['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $email = 'ti@alphaclin.net.br';
    
    echo "=== Debug: Verificar Email ===\n";
    echo "Email procurado: $email\n\n";
    
    // Buscar todos os emails
    $stmt = $db->query('SELECT id, nome, email, perfil FROM usuarios ORDER BY id');
    $usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "=== Todos os usuários no banco ===\n";
    foreach ($usuarios as $u) {
        echo "ID: {$u['id']} | Email: {$u['email']} | Nome: {$u['nome']} | Perfil: {$u['perfil']}\n";
    }
    
    echo "\n=== Verificar email específico ===\n";
    $stmt = $db->prepare('SELECT id, nome, email FROM usuarios WHERE email = :email');
    $stmt->execute(['email' => $email]);
    $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($resultado) {
        echo "✅ EMAIL ENCONTRADO!\n";
        echo "ID: {$resultado['id']}\n";
        echo "Nome: {$resultado['nome']}\n";
        echo "Email: {$resultado['email']}\n";
    } else {
        echo "❌ EMAIL NÃO ENCONTRADO NO BANCO\n";
        echo "O email $email não existe na tabela usuarios.\n";
    }
    
    // Verificar se há emails duplicados ou similares
    echo "\n=== Emails similares (contendo 'alphaclin') ===\n";
    $stmt = $db->prepare("SELECT id, nome, email FROM usuarios WHERE email LIKE :pattern");
    $stmt->execute(['pattern' => '%alphaclin%']);
    $similares = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (count($similares) > 0) {
        foreach ($similares as $s) {
            echo "ID: {$s['id']} | Email: {$s['email']} | Nome: {$s['nome']}\n";
        }
    } else {
        echo "Nenhum email encontrado com 'alphaclin'\n";
    }
    
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}
