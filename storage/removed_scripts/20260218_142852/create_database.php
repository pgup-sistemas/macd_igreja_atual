<?php
/**
 * Script para criar o banco de dados e tabelas
 * Execute via navegador: http://localhost/igreja/create_database.php
 */

// Carregar configuração do config.php
$config = require __DIR__ . '/config/config.php';
if (empty($config['debug'])) {
    http_response_code(403);
    die('Acesso proibido. Este script está disponível apenas em ambiente de debug.');
}

$host = $config['db']['host'];
$user = $config['db']['user'];
$password = $config['db']['password'];
$database = $config['db']['database'];
$charset = $config['db']['charset'];

// Credenciais do usuário admin
$adminEmail = 'macd@igreja.com';
$adminSenha = 'macd#123';

echo "<!DOCTYPE html>
<html>
<head>
    <meta charset='UTF-8'>
    <title>Criar Banco de Dados</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; }
        .success { color: #28a745; background: #d4edda; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .error { color: #dc3545; background: #f8d7da; padding: 10px; border-radius: 4px; margin: 10px 0; }
        .info { color: #004085; background: #d1ecf1; padding: 10px; border-radius: 4px; margin: 10px 0; }
        pre { background: #f8f9fa; padding: 10px; border-radius: 4px; overflow-x: auto; }
    </style>
</head>
<body>
<div class='container'>
    <h1>🗄️ Criar Banco de Dados</h1>";

try {
    // Conectar sem especificar o banco
    $pdo = new PDO(
        "mysql:host=$host;charset=$charset",
        $user,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    
    echo "<div class='success'>✓ Conectado ao MySQL com sucesso!</div>";
    
    // Criar banco de dados se não existir
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$database` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "<div class='success'>✓ Banco de dados '$database' criado/verificado!</div>";
    
    // Selecionar o banco
    $pdo->exec("USE `$database`");
    
    // Ler e executar schema.sql
    $schemaFile = __DIR__ . '/database/schema.sql';
    if (file_exists($schemaFile)) {
        echo "<div class='info'>=== Executando schema.sql ===</div>";
        $schema = file_get_contents($schemaFile);
        
        // Remover comentários e dividir em comandos
        $schema = preg_replace('/--.*$/m', '', $schema);
        $commands = array_filter(
            array_map('trim', explode(';', $schema)),
            function($cmd) {
                return !empty($cmd) && !preg_match('/^\s*$/', $cmd);
            }
        );
        
        foreach ($commands as $command) {
            if (!empty(trim($command))) {
                try {
                    // Ignorar INSERT de usuário admin do schema.sql
                    if (stripos($command, 'INSERT INTO usuarios') !== false) {
                        echo "  (Ignorando INSERT de usuarios do schema.sql)<br>";
                        continue;
                    }
                    $pdo->exec($command);
                } catch (PDOException $e) {
                    // Ignorar erros de tabela já existente
                    if (strpos($e->getMessage(), 'already exists') === false) {
                        echo "<div class='warning'>⚠ Aviso: " . $e->getMessage() . "</div>";
                    }
                }
            }
        }
        echo "<div class='success'>✓ Schema executado!</div>";
    } else {
        echo "<div class='error'>❌ Arquivo schema.sql não encontrado!</div>";
    }
    
    // Verificar/criar usuário admin
    $admin = $pdo->query("SELECT * FROM usuarios WHERE email = '$adminEmail'")->fetch();
    if ($admin) {
        echo "<div class='success'>✓ Usuário admin já existe!</div>";
        
        // Verificar se a senha está correta
        if (!password_verify($adminSenha, $admin['senha'])) {
            echo "<div class='warning'>⚠ Senha incorreta! Corrigindo...</div>";
            $hashCorreto = password_hash($adminSenha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE usuarios SET senha = :senha, ativo = 1, perfil = 'admin' WHERE email = :email");
            $stmt->execute(['senha' => $hashCorreto, 'email' => $adminEmail]);
            echo "<div class='success'>✓ Senha corrigida!</div>";
        }
    } else {
        // Criar usuário admin com hash correto
        echo "<div class='warning'>⚠ Usuário admin não encontrado! Criando...</div>";
        $hashAdmin = password_hash($adminSenha, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare(
            "INSERT INTO usuarios (nome, email, senha, perfil, ativo, data_criacao)
             VALUES (:nome, :email, :senha, 'admin', 1, NOW())"
        );
        $stmt->execute([
            'nome' => 'Admin MACD',
            'email' => $adminEmail,
            'senha' => $hashAdmin,
        ]);
        echo "<div class='success'>✓ Usuário admin criado!</div>";
    }
    
    echo "<div class='success'><h2>✅ Banco de dados configurado com sucesso!</h2></div>";
    echo "<div class='info'><h3>Credenciais de acesso:</h3>";
    echo "<ul>";
    echo "<li>Email: <strong>$adminEmail</strong></li>";
    echo "<li>Senha: <strong>$adminSenha</strong></li>";
    echo "</ul>";
    echo "<p><a href='login'>Ir para Login</a></p>";
    
} catch (PDOException $e) {
    echo "<div class='error'><h2>❌ ERRO</h2>";
    echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
    echo "<p>Verifique as configurações do banco de dados em config/config.php</p>";
    echo "</div>";
}

echo "</div></body></html>";
?>
