<?php $viewFile = __FILE__; ?>
<div class="row justify-content-center">
    <div class="col-11 col-sm-8 col-md-6 col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header bg-white border-bottom-0 text-center py-4">
                <i class="bi bi-house-door-fill text-primary" style="font-size: 2.5rem;"></i>
                <h4 class="fw-bold text-primary mb-1">Gestão de Células</h4>
                <p class="text-muted small mb-0">Sistema de acompanhamento de células da igreja</p>
            </div>
            <div class="card-body pt-0">
                <div class="text-center mb-4">
                    <h5 class="fw-bold">Login</h5>
                    <p class="text-muted small mb-0">Acesse com seu usuário</p>
                </div>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger small"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php
                // Detectar caminho base
                $scriptName = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
                $basePath = dirname($scriptName);
                $basePath = rtrim($basePath, '/');
                if ($basePath === '' || $basePath === '.' || $basePath === '\\') {
                    $basePath = '';
                } else {
                    $basePath = '/' . ltrim($basePath, '/');
                }
                $loginPath = $basePath . '/login';
                ?>
                <form method="POST" action="<?= htmlspecialchars($loginPath) ?>">
                    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf_token ?? '') ?>">
                    <div class="mb-3">
                        <label class="form-label">Usuário (e-mail)</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">Entrar</button>
                </form>
                <div class="text-center mt-3">
                    <a href="<?= htmlspecialchars($basePath . '/forgot-password') ?>" class="text-decoration-none small">
                        <i class="bi bi-key me-1"></i>Esqueci minha senha
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

