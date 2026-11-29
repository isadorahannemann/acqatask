<?php
$resumo = $resumo ?? ['total' => 0, 'pendentes' => 0, 'em_andamento' => 0, 'concluidas' => 0];
$rotuloFiltro = $rotuloFiltro ?? 'Todas as Tarefas';
$filtroAtivo = $filtroAtivo ?? 'todas';
$tarefas = $tarefas ?? [];

require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <div>
        <h2>Visão Geral</h2>
        <p>Olá, <strong><?= htmlspecialchars($_SESSION['usuario_nome'] ?? 'Usuário', ENT_QUOTES, 'UTF-8') ?></strong>! Acompanhe suas tarefas abaixo.</p>
    </div>
    <div class="header-actions">
        <a href="index.php?route=tarefas" class="btn btn-outline">Lista de Tarefas</a>
        <a href="index.php?route=tarefas/criar" class="btn btn-primary">+ Adicionar Tarefa</a>
    </div>
</div>

<?php if (!empty($sucesso)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if (!empty($erro)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="kpi-grid">
    <div class="kpi-card">
        <span class="kpi-label">Total de Tarefas</span>
        <strong class="kpi-value"><?= $resumo['total'] ?></strong>
    </div>
    <div class="kpi-card kpi-pending">
        <span class="kpi-label">Pendentes</span>
        <strong class="kpi-value"><?= $resumo['pendentes'] ?></strong>
    </div>
    <div class="kpi-card kpi-progress">
        <span class="kpi-label">Em Andamento</span>
        <strong class="kpi-value"><?= $resumo['em_andamento'] ?></strong>
    </div>
    <div class="kpi-card kpi-done">
        <span class="kpi-label">Concluídas</span>
        <strong class="kpi-value"><?= $resumo['concluidas'] ?></strong>
    </div>
</section>

<section class="card">
    <div class="section-toolbar">
        <div>
            <h3>Lista de Tarefas: <span class="highlight-text"><?= htmlspecialchars($rotuloFiltro, ENT_QUOTES, 'UTF-8') ?></span></h3>
            <small>Organize e seja mais produtivo!</small>
        </div>
        <div class="filter-pills">
            <a href="index.php?route=dashboard&filtro=todas" class="pill <?= $filtroAtivo === 'todas' ? 'active' : '' ?>">Todas</a>
            <a href="index.php?route=dashboard&filtro=pendentes" class="pill <?= $filtroAtivo === 'pendentes' ? 'active' : '' ?>">Pendentes</a>
            <a href="index.php?route=dashboard&filtro=alta" class="pill <?= $filtroAtivo === 'alta' ? 'active' : '' ?>">Prioridade Alta</a>
            <a href="index.php?route=dashboard&filtro=concluidas" class="pill <?= $filtroAtivo === 'concluidas' ? 'active' : '' ?>">Concluídas</a>
        </div>
    </div>

    <?php if (empty($tarefas)): ?>
        <div class="empty-state">
            <p>Nenhuma tarefa encontrada neste filtro.</p>
            <a href="index.php?route=tarefas/criar" class="btn btn-primary">Criar primeira tarefa</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Categoria</th>
                        <th>Prioridade</th>
                        <th>Status</th>
                        <th>Prazo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tarefas as $t): ?>
                        <tr>
                            <td>
                                <strong><?= htmlspecialchars($t['titulo'], ENT_QUOTES, 'UTF-8') ?></strong>
                                <?php if (!empty($t['descricao'])): ?>
                                    <div class="text-muted"><?= htmlspecialchars($t['descricao'], ENT_QUOTES, 'UTF-8') ?></div>
                                <?php endif; ?>
                            </td>
                            <td><span class="tag-cat"><?= htmlspecialchars($t['categoria'], ENT_QUOTES, 'UTF-8') ?></span></td>
                            <td>
                                <span class="badge prio-<?= strtolower($t['prioridade']) ?>">
                                    <?= htmlspecialchars($t['prioridade'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge status-<?= strtolower(str_replace(' ', '-', $t['status'])) ?>">
                                    <?= htmlspecialchars($t['status'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </td>
                            <td><?= $t['data_limite'] ? date('d/m/Y', strtotime($t['data_limite'])) : '—' ?></td>
                            <td class="actions-cell">
                                <?php if ($t['status'] !== 'Concluida'): ?>
                                    <a href="index.php?route=tarefas/concluir&id=<?= (int)$t['id'] ?>&origem=dashboard" class="btn-sm btn-success">Concluir</a>
                                <?php endif; ?>
                                <a href="index.php?route=tarefas/editar&id=<?= (int)$t['id'] ?>" class="btn-sm btn-edit">Editar</a>
                                <a href="index.php?route=tarefas/excluir&id=<?= (int)$t['id'] ?>&origem=dashboard" class="btn-sm btn-danger" onclick="return confirm('Deseja realmente excluir esta tarefa?');">Excluir</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>