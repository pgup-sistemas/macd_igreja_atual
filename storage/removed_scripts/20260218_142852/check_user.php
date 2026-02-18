<?php
/**
 * Verificar se o usuário admin existe
 * Execute via linha de comando: php check_user.php
 */

$host = 'igreja_macd.mysql.dbaas.com.br';
$user = 'igreja_macd';
$password = 'iGreja#26';
$database = 'igreja_macd';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $user,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    echo "Conectado ao banco!\n\n";
    
    // Verificar se o usuário existe
    $stmt = $pdo->query("SELECT id, nome, email, perfil, ativo FROM usuarios WHERE email = 'macd@igreja.com'");
    $admin = $stmt->fetch();
    
    if ($admin) {
        echo "Usuário encontrado:\n";
        echo "ID: " . $admin['id'] . "\n";
        echo "Nome: " . $admin['nome'] . "\n";
        echo "Email: " . $admin['email'] . "\n";
        echo "Perfil: " . $admin['perfil'] . "\n";
        echo "Ativo: " . ($admin['ativo'] ? 'Sim' : 'Não') . "\n";
    } else {
        echo "Usuário macd@igreja.com NÃO encontrado!\n";
        echo "\nPara criar, execute no phpMyAdmin:\n\n";
        
        $hash = password_hash('macd#123', PASSWORD_DEFAULT);
        $sql = "INSERT INTO usuarios (nome, email, senha, perfil, ativo, data_criacao)
                VALUES ('Admin MACD', 'macd@igreja.com', '$hash', 'admin', 1, NOW())";
        echo $sql . "\n";
    }
    
} catch (PDOException $e) {
    echo "Erro: " . $e->getMessage() . "\n";
}
