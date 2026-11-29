<?php require __DIR__ . '/../layouts/header.php'; ?>

<div class="page-header">
    <div>
        <h2>Adicionar Nova Tarefa</h2>
        <p>Cadastre uma nova tarefa vinculada à sua conta.</p>
    </div>
    <a href="index.php?route=dashboard" class="btn btn-outline">Voltar ao Dashboard</a>
</div>

<?php if (!empty($erro)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($erro, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<section class="card form-card">
    <form action="index.php?route=tarefas/salvar" method="POST" class="form-stack">
        <div class="form-group">
            <label for="titulo">Título da Tarefa *</label>
            <input type="text" id="titulo" name="titulo" placeholder="Ex: Lavar Louça" required>
        </div>

        <div class="form-group">
            <label for="descricao">Descrição Detalhada</label>
            <textarea id="descricao" name="descricao" rows="4" placeholder="Descreva os detalhes, necessidades ou observações da tarefa..."></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="categoria">Categoria</label>
                <select id="categoria" name="categoria">
                    <option value="Desenvolvimento">Desenvolvimento</option>
                    <option value="Faculdade / Estudos">Faculdade / Estudos</option>
                    <option value="Trabalho">Trabalho</option>
                    <option value="Pessoal">Pessoal</option>
                    <option value="Geral" selected>Geral</option>
                </select>
            </div>

            <div class="form-group">
                <label for="prioridade">Prioridade</label>
                <select id="prioridade" name="prioridade">
                    <option value="Baixa">Baixa</option>
                    <option value="Media" selected>Média</option>
                    <option value="Alta">Alta</option>
                </select>
            </div>

            <div class="form-group">
                <label for="status">Status Inicial</label>
                <select id="status" name="status">
                    <option value="Pendente" selected>Pendente</option>
                    <option value="Em Andamento">Em Andamento</option>
                    <option value="Concluida">Concluída</option>
                </select>
            </div>

            <div class="form-group">
                <label for="data_limite">Data Limite</label>
                <input type="date" id="data_limite" name="data_limite">
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Salvar Tarefa</button>
            <a href="index.php?route=dashboard" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>