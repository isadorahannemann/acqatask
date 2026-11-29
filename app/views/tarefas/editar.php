<?php
$tarefa = $tarefa ?? [
    'id'          => 0,
    'titulo'      => '',
    'descricao'   => '',
    'categoria'   => 'Geral',
    'prioridade'  => 'Media',
    'status'      => 'Pendente',
    'data_limite' => '',
];

require __DIR__ . '/../layouts/header.php';
?>

<div class="page-header">
    <div>
        <h2>Editar Tarefa #<?= (int) $tarefa['id'] ?></h2>
        <p>Atualize as informações, prioridade ou status da tarefa selecionada.</p>
    </div>
    <a href="index.php?route=tarefas" class="btn btn-outline">Voltar à Lista</a>
</div>

<?php if (!empty($erro)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="card form-card">
    <form action="index.php?route=tarefas/atualizar" method="POST" class="form-stack">
        <input type="hidden" name="id" value="<?= (int) $tarefa['id'] ?>">

        <div class="form-group">
            <label for="titulo">Título da Tarefa *</label>
            <input type="text" id="titulo" name="titulo" value="<?= htmlspecialchars($tarefa['titulo'], ENT_QUOTES, 'UTF-8') ?>" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição Detalhada</label>
            <textarea id="descricao" name="descricao" rows="4"><?= htmlspecialchars($tarefa['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="categoria">Categoria</label>
                <select id="categoria" name="categoria">
                    <?php
                    $categorias = ['Desenvolvimento', 'Faculdade / Estudos', 'Trabalho', 'Pessoal', 'Geral'];
                    foreach ($categorias as $cat):
                    ?>
                        <option value="<?= $cat ?>" <?= $tarefa['categoria'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="prioridade">Prioridade</label>
                <select id="prioridade" name="prioridade">
                    <option value="Baixa" <?= $tarefa['prioridade'] === 'Baixa' ? 'selected' : '' ?>>Baixa</option>
                    <option value="Media" <?= $tarefa['prioridade'] === 'Media' ? 'selected' : '' ?>>Média</option>
                    <option value="Alta" <?= $tarefa['prioridade'] === 'Alta' ? 'selected' : '' ?>>Alta</option>
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="Pendente" <?= $tarefa['status'] === 'Pendente' ? 'selected' : '' ?>>Pendente</option>
                    <option value="Em Andamento" <?= $tarefa['status'] === 'Em Andamento' ? 'selected' : '' ?>>Em Andamento</option>
                    <option value="Concluida" <?= $tarefa['status'] === 'Concluida' ? 'selected' : '' ?>>Concluída</option>
                </select>
            </div>

            <div class="form-group">
                <label for="data_limite">Data Limite</label>
                <input type="date" id="data_limite" name="data_limite" value="<?= htmlspecialchars($tarefa['data_limite'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            <a href="index.php?route=tarefas" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>