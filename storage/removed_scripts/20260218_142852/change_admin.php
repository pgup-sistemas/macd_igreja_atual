<?php
/**
 * Script para alterar credenciais do usuário admin
 * Execute via navegador: http://localhost/igreja/change_admin.php
 */

// Ativar exibição de erros para debug
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Carregar configuração do config.php
try {
    if (!file_exists(__DIR__ . '/config/config.php')) {
        throw new Exception('Arquivo config/config.php não encontrado em: ' . __DIR__ . '/config/config.php');
    }
    $config = require __DIR__ . '/config/config.php';
} catch (Exception $e) {
    die('<h2>Erro ao carregar configuração:</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>');
}

// Proteger script em produção
if (empty($config['debug'])) {
    http_response_code(403);
    die('Acesso proibido. Este script está disponível apenas em ambiente de debug.');
}

try {
    $host = $config['db']['host'] ?? null;
    $user = $config['db']['user'] ?? null;
    $password = $config['db']['password'] ?? null;
    $database = $config['db']['database'] ?? null;
    $charset = $config['db']['charset'] ?? 'utf8mb4';
    if (!$host || !$user || !$database) {
        throw new Exception('Configurações de banco de dados incompletas. Host: ' . ($host ?? 'VAZIO') . ', User: ' . ($user ?? 'VAZIO') . ', DB: ' . ($database ?? 'VAZIO'));
    }
} catch (Exception $e) {
    die('<h2>❌ Erro de configuração:</h2><p>' . htmlspecialchars($e->getMessage()) . '</p>');
}

$mensagem = '';
$tipo_mensagem = '';

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $novo_email = trim($_POST['novo_email'] ?? '');
    $nova_senha = trim($_POST['nova_senha'] ?? '');
    $confirmar_senha = trim($_POST['confirmar_senha'] ?? '');
    // Validações
    if (empty($novo_email)) {
        $mensagem = '❌ Email não pode estar vazio!';
        $tipo_mensagem = 'error';
    } elseif (!filter_var($novo_email, FILTER_VALIDATE_EMAIL)) {
        $mensagem = '❌ Email inválido! Use o formato correto (ex: admin@email.com)';
        $tipo_mensagem = 'error';
    } elseif (empty($nova_senha)) {
        $mensagem = '❌ Senha não pode estar vazia!';
        $tipo_mensagem = 'error';
    } elseif (strlen($nova_senha) < 6) {
        $mensagem = '❌ Senha deve ter no mínimo 6 caracteres!';
        $tipo_mensagem = 'error';
    } elseif ($nova_senha !== $confirmar_senha) {
        $mensagem = '❌ As senhas não conferem!';
        $tipo_mensagem = 'error';
    } else {
        try {
            // Conectar ao banco
            $dsn = "mysql:host=$host;dbname=$database;charset=$charset";
            $pdo = new PDO(
                $dsn,
                $user,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
            // Hash da nova senha
            $senha_hash = password_hash($nova_senha, PASSWORD_BCRYPT);
            // Buscar usuário admin
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE role = 'admin' LIMIT 1");
            $stmt->execute();
            $admin = $stmt->fetch();
            if ($admin) {
                // Atualizar admin existente
                $stmt = $pdo->prepare("UPDATE usuarios SET email = ?, password = ? WHERE id = ?");
                $stmt->execute([$novo_email, $senha_hash, $admin['id']]);
                $mensagem = "✅ Usuário admin atualizado com sucesso!\n\nNovas credenciais:\n📧 Email: $novo_email\n🔒 Senha: $nova_senha\n\n⚠️ Guarde essas informações em local seguro!";
                $tipo_mensagem = 'success';
            } else {
                $mensagem = '❌ Nenhum usuário admin encontrado no sistema!';
                $tipo_mensagem = 'error';
            }
            $pdo = null;
        } catch (PDOException $e) {
            $mensagem = '❌ Erro de banco de dados: ' . $e->getMessage();
            $tipo_mensagem = 'error';
        } catch (Exception $e) {
            $mensagem = '❌ Erro: ' . $e->getMessage();
            $tipo_mensagem = 'error';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alterar Admin</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f5f5; }
        .container { max-width: 500px; margin: 40px auto; background: white; padding: 40px; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        h1 { color: #333; text-align: center; margin-bottom: 10px; }
        .subtitle { color: #666; text-align: center; margin-bottom: 30px; font-size: 14px; }
        .mensagem { padding: 15px; border-radius: 8px; margin-bottom: 20px; white-space: pre-line; line-height: 1.6; }
        .success { color: #155724; background: #d4edda; border: 1px solid #c3e6cb; }
        .error { color: #721c24; background: #f8d7da; border: 1px solid #f5c6cb; }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; color: #333; font-weight: 600; font-size: 14px; }
        input[type="email"], input[type="password"] { width: 100%; padding: 12px 15px; border: 2px solid #e0e0e0; border-radius: 6px; font-size: 14px; transition: border-color 0.3s; }
        input[type="email"]:focus, input[type="password"]:focus { outline: none; border-color: #667eea; box-shadow: 0 0 0 3px rgba(102,126,234,0.1); }
        .button-group { display: flex; gap: 10px; margin-top: 30px; }
        button, a.button { flex: 1; padding: 12px; border: none; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; transition: all 0.3s; text-decoration: none; text-align: center; display: inline-block; }
        .btn-submit { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 5px 20px rgba(102,126,234,0.4); }
        .btn-reset { background: #e0e0e0; color: #333; }
        .btn-reset:hover { background: #d0d0d0; }
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid #e0e0e0; text-align: center; font-size: 12px; color: #999; }
        .info-box { background: #f0f7ff; border-left: 4px solid #667eea; padding: 15px; border-radius: 4px; margin-top: 20px; font-size: 13px; color: #004085; line-height: 1.6; }
        .icon { font-size: 36px; text-align: center; margin-bottom: 15px; }
    </style>
</head>
<body>
<div class="container">
    <div class="icon">🔐</div>
    <h1>Alterar Admin</h1>
    <p class="subtitle">Atualize as credenciais do usuário administrador</p>
    <?php if (!empty($mensagem)): ?>
        <div class="mensagem <?php echo $tipo_mensagem; ?>">
            <?php echo htmlspecialchars($mensagem); ?>
        </div>
    <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label for="novo_email">📧 Novo Email do Admin</label>
            <input type="email" id="novo_email" name="novo_email" placeholder="admin@email.com" required autocomplete="email">
        </div>
        <div class="form-group">
            <label for="nova_senha">🔒 Nova Senha</label>
            <input type="password" id="nova_senha" name="nova_senha" placeholder="Mínimo 6 caracteres" required autocomplete="new-password">
        </div>
        <div class="form-group">
            <label for="confirmar_senha">🔒 Confirmar Senha</label>
            <input type="password" id="confirmar_senha" name="confirmar_senha" placeholder="Repita a senha" required autocomplete="new-password">
        </div>
        <div class="button-group">
            <button type="submit" class="btn-submit">✓ Alterar Admin</button>
            <button type="reset" class="btn-reset">↻ Limpar</button>
        </div>
    </form>
    <div class="info-box">
        <strong>ℹ️ Informações Importantes:</strong><br>
        • A senha deve ter no mínimo 6 caracteres<br>
        • Use um email válido e seguro<br>
        • Guarde as novas credenciais em local seguro<br>
        • Após alterar, você precisará fazer login novamente
    </div>
    <div class="footer">
        <p>Sistema de Gestão de Células - Igreja</p>
        <p>⚠️ Mantenha este arquivo seguro e delete-o após usar</p>
    </div>
</div>
</body>
</html>
