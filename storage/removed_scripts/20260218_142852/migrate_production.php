<?php
/**
 * Script para migrar banco de dados em produção
 * Adiciona campos de onboarding se não existirem
 */

require_once 'vendor/autoload.php';
require_once 'src/Core/Database.php';

use Src\Core\Database;

echo "=== Migração Banco de Dados Produção ===\n";

try {
    $config = require 'config/database.php';
    $db = Database::getConnection($config['db']);
    echo "✓ Conexão com banco estabelecida\n";
    
    // Verificar e adicionar campo onboarding_completo
    echo "\n--- Verificando campo onboarding_completo ---\n";
    $result = $db->query("SHOW COLUMNS FROM usuarios LIKE 'onboarding_completo'");
    if ($result->rowCount() === 0) {
        $db->exec("ALTER TABLE usuarios ADD COLUMN onboarding_completo TINYINT(1) NOT NULL DEFAULT 0");
        echo "✓ Campo onboarding_completo adicionado\n";
    } else {
        echo "✓ Campo onboarding_completo já existe\n";
    }
    
    // Verificar e adicionar campo mostrar_onboarding
    echo "\n--- Verificando campo mostrar_onboarding ---\n";
    $result = $db->query("SHOW COLUMNS FROM usuarios LIKE 'mostrar_onboarding'");
    if ($result->rowCount() === 0) {
        $db->exec("ALTER TABLE usuarios ADD COLUMN mostrar_onboarding TINYINT(1) NOT NULL DEFAULT 1");
        echo "✓ Campo mostrar_onboarding adicionado\n";
    } else {
        echo "✓ Campo mostrar_onboarding já existe\n";
    }
    
    // Verificar estrutura final
    echo "\n--- Estrutura atual da tabela usuarios ---\n";
    $result = $db->query("DESCRIBE usuarios");
    while ($row = $result->fetch()) {
        echo "- {$row['Field']}: {$row['Type']} " . ($row['Null'] === 'NO' ? 'NOT NULL' : 'NULL') . "\n";
    }
    
    echo "\n✅ Migração concluída com sucesso!\n";
    
} catch (Exception $e) {
    echo "❌ Erro na migração: " . $e->getMessage() . "\n";
    exit(1);
}
?>
