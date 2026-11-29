<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tchau Procastinação</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="auth-body">
    <div class="auth-wrapper">
        <header class="auth-header">
            <span class="badge-pill">Organize e seja mais produtivo!</span>
            <h1>Tchau Procastinação</h1>
            <p>Organize seu trabalho com segurança e clareza.</p>
        </header>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <?php if (!empty($sucesso)): ?>
            <div class="alert alert-success"><?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <div class="auth-grid">
 
            <section class="card auth-card">
                <h2>Entrar na Conta</h2>
                <p class="card-subtitle">Acesse seu painel pessoal de tarefas.</p>

                <form action="index.php?route=auth/login" method="POST" class="form-stack">
                    <div class="form-group">
                        <label for="login_email">E-mail</label>
                        <input type="email" id="login_email" name="email" placeholder="seuemail@dominio.com" required>
                    </div>

                    <div class="form-group">
                        <label for="login_senha">Senha</label>
                        <input type="password" id="login_senha" name="senha" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">Acessar Dashboard</button>
                </form>
            </section>

            <section class="card auth-card auth-card-register">
                <h2>Criar Novo Cadastro</h2>
                <p class="card-subtitle">Suas credenciais são protegidas com criptografia bcrypt.</p>

                <form action="index.php?route=auth/registrar" method="POST" class="form-stack">
                    <div class="form-group">
                        <label for="cad_nome">Nome Completo</label>
                        <input type="text" id="cad_nome" name="nome" placeholder="Ex: Isadora Hannemann" required>
                    </div>

                    <div class="form-group">
                        <label for="cad_email">E-mail</label>
                        <input type="email" id="cad_email" name="email" placeholder="seuemail@dominio.com" required>
                    </div>

                    <div class="form-group">
                        <label for="cad_senha">Senha (mín. 6 caracteres)</label>
                        <input type="password" id="cad_senha" name="senha" minlength="6" placeholder="Crie uma senha forte" required>
                    </div>

                    <button type="submit" class="btn btn-secondary btn-full">Cadastrar Usuário</button>
                </form>
            </section>
        </div>
    </div>
</body>
</html>