<?php
/** @var string $rotuloFiltro */
/** @var string $filtroAtivo */
/** @var array $tarefas */

$rotuloFiltro = $rotuloFiltro ?? 'Todas as Tarefas';
$filtroAtivo  = $filtroAtivo ?? 'todas';
$tarefas      = $tarefas ?? [];

require __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div>
        <h2>Gerenciamento Completo de Tarefas (CRUD)</h2>
        <p>Crie, filtre, edite ou remova registros do banco de dados MySQL.</p>
    </div>
    <a href="index.php?route=tarefas/criar" class="btn btn-primary">+ Nova Tarefa</a>
</div>

<?php if (!empty($sucesso)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($sucesso, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<?php if (!empty($erro)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="card">
    <div class="section-toolbar">
        <h3>Exibindo: <span class="highlight-text"><?= htmlspecialchars($rotuloFiltro, ENT_QUOTES, 'UTF-8') ?></span></h3>
        <div class="filter-pills">
            <a href="index.php?route=tarefas&filtro=todas" class="pill <?= $filtroAtivo === 'todas' ? 'active' : '' ?>">Todas</a>
            <a href="index.php?route=tarefas&filtro=pendentes" class="pill <?= $filtroAtivo === 'pendentes' ? 'active' : '' ?>">Pendentes</a>
            <a href="index.php?route=tarefas&filtro=alta" class="pill <?= $filtroAtivo === 'alta' ? 'active' : '' ?>">Prioridade Alta</a>
            <a href="index.php?route=tarefas&filtro=concluidas" class="pill <?= $filtroAtivo === 'concluidas' ? 'active' : '' ?>">Concluídas</a>
        </div>
    </div>

    <?php if (empty($tarefas)): ?>
        <div class="empty-state">
            <p>Nenhuma tarefa cadastrada nesta visão.</p>
            <a href="index.php?route=tarefas/criar" class="btn btn-primary">Adicionar Tarefa</a>
        </div>
    <?php else: ?>
        <div class="cards-list">
            <?php foreach ($tarefas as $t): ?>
                <article class="task-item-card">
                    <div class="task-item-header">
                        <div>
                            <span class="tag-cat"><?= htmlspecialchars($t['categoria'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="badge prio-<?= strtolower($t['prioridade']) ?>"><?= htmlspecialchars($t['prioridade'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="badge status-<?= strtolower(str_replace(' ', '-', $t['status'])) ?>"><?= htmlspecialchars($t['status'], ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                        <small class="text-muted">
                            Prazo: <?= $t['data_limite'] ? date('d/m/Y', strtotime($t['data_limite'])) : 'Sem prazo' ?>
                        </small>
                    </div>

                    <h4><?= htmlspecialchars($t['titulo'], ENT_QUOTES, 'UTF-8') ?></h4>
                    <p><?= nl2br(htmlspecialchars($t['descricao'] ?: 'Sem descrição adicional.', ENT_QUOTES, 'UTF-8')) ?></p>

                    <div class="task-item-footer">
                        <?php if ($t['status'] !== 'Concluida'): ?>
                            <a href="index.php?route=tarefas/concluir&id=<?= (int)$t['id'] ?>&origem=tarefas" class="btn-sm btn-success">Marcar Concluída</a>
                        <?php endif; ?>
                        <a href="index.php?route=tarefas/editar&id=<?= (int)$t['id'] ?>" class="btn-sm btn-edit">Editar (Update)</a>
                        <a href="index.php?route=tarefas/excluir&id=<?= (int)$t['id'] ?>&origem=tarefas" class="btn-sm btn-danger" onclick="return confirm('Confirmar exclusão permanente desta tarefa?');">Excluir (Delete)</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>