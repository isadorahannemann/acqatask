<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tchau Procastinação</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<div class="app-shell">
    <header class="topbar">
        <a href="index.php?route=dashboard" class="brand">
            <span class="brand-dot"></span>
            <h1>Tchau Procastinação</h1>
        </a>

        <nav class="nav-menu">
            <a href="index.php?route=dashboard" class="nav-link <?= ($paginaAtual ?? '') === 'dashboard' ? 'active' : '' ?>">
                Dashboard
            </a>
            <a href="index.php?route=tarefas" class="nav-link <?= ($paginaAtual ?? '') === 'tarefas' ? 'active' : '' ?>">
                Lista de Tarefas
            </a>
            <a href="index.php?route=tarefas/criar" class="nav-link <?= ($paginaAtual ?? '') === 'criar' ? 'active' : '' ?>">
                + Nova Tarefa
            </a>
        </nav>

        <div class="topbar-user">
            <span class="user-name"><?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário', ENT_QUOTES, 'UTF-8') ?></span>
            <a href="index.php?route=logout" class="btn-logout">Sair</a>
        </div>
    </header>

    <main class="main-content">