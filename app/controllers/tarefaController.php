<?php

namespace App\Controllers;

use App\Models\Tarefa;
use App\Patterns\TodasTarefasStrategy;
use App\Patterns\TarefasPendentesStrategy;
use App\Patterns\TarefasAltaPrioridadeStrategy;
use App\Patterns\TarefasConcluidasStrategy;
use App\Patterns\TarefaFiltroStrategy;

class TarefaController
{
    private Tarefa $tarefaModel;

    public function __construct()
    {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: index.php?route=login');
            exit;
        }
        $this->tarefaModel = new Tarefa();
    }

    private function resolverEstrategia(string $filtro): TarefaFiltroStrategy
    {
        return match ($filtro) {
            'pendentes'  => new TarefasPendentesStrategy(),
            'alta'       => new TarefasAltaPrioridadeStrategy(),
            'concluidas' => new TarefasConcluidasStrategy(),
            default      => new TodasTarefasStrategy(),
        };
    }

    public function index(): void
    {
        $usuarioId = (int) $_SESSION['usuario_id'];
        $filtroAtivo = $_GET['filtro'] ?? 'todas';

        $strategy = $this->resolverEstrategia($filtroAtivo);
        $tarefas  = $this->tarefaModel->listarComEstrategia($usuarioId, $strategy);
        $rotuloFiltro = $strategy->getTituloFiltro();

        $sucesso = $_SESSION['flash_sucesso'] ?? null;
        $erro    = $_SESSION['flash_erro'] ?? null;
        unset($_SESSION['flash_sucesso'], $_SESSION['flash_erro']);

        $paginaAtual = 'tarefas';
        require __DIR__ . '/../Views/tarefas/index.php';
    }

    public function criar(): void
    {
        $erro = $_SESSION['flash_erro'] ?? null;
        unset($_SESSION['flash_erro']);

        $paginaAtual = 'criar';
        require __DIR__ . '/../Views/tarefas/criar.php';
    }

    public function salvar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=tarefas/criar');
            exit;
        }

        $titulo = trim($_POST['titulo'] ?? '');
        if ($titulo === '') {
            $_SESSION['flash_erro'] = 'O título da tarefa é obrigatório.';
            header('Location: index.php?route=tarefas/criar');
            exit;
        }

        $dados = [
            'usuario_id'  => (int) $_SESSION['usuario_id'],
            'titulo'      => $titulo,
            'descricao'   => trim($_POST['descricao'] ?? ''),
            'categoria'   => trim($_POST['categoria'] ?? 'Geral'),
            'prioridade'  => $_POST['prioridade'] ?? 'Media',
            'status'      => $_POST['status'] ?? 'Pendente',
            'data_limite' => $_POST['data_limite'] ?? null,
        ];

        if ($this->tarefaModel->criar($dados)) {
            $_SESSION['flash_sucesso'] = 'Tarefa adicionada com sucesso!';
        } else {
            $_SESSION['flash_erro'] = 'Não foi possível salvar a tarefa.';
        }

        header('Location: index.php?route=dashboard');
        exit;
    }

    public function editar(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $usuarioId = (int) $_SESSION['usuario_id'];

        $tarefa = $this->tarefaModel->buscarPorId($id, $usuarioId);
        if (!$tarefa) {
            $_SESSION['flash_erro'] = 'Tarefa não encontrada.';
            header('Location: index.php?route=tarefas');
            exit;
        }

        $erro = $_SESSION['flash_erro'] ?? null;
        unset($_SESSION['flash_erro']);

        $paginaAtual = 'tarefas';
        require __DIR__ . '/../Views/tarefas/editar.php';
    }

    public function atualizar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=tarefas');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $usuarioId = (int) $_SESSION['usuario_id'];
        $titulo = trim($_POST['titulo'] ?? '');

        if ($titulo === '') {
            $_SESSION['flash_erro'] = 'O título da tarefa é obrigatório.';
            header("Location: index.php?route=tarefas/editar&id={$id}");
            exit;
        }

        $dados = [
            'titulo'      => $titulo,
            'descricao'   => trim($_POST['descricao'] ?? ''),
            'categoria'   => trim($_POST['categoria'] ?? 'Geral'),
            'prioridade'  => $_POST['prioridade'] ?? 'Media',
            'status'      => $_POST['status'] ?? 'Pendente',
            'data_limite' => $_POST['data_limite'] ?? null,
        ];

        if ($this->tarefaModel->atualizar($id, $usuarioId, $dados)) {
            $_SESSION['flash_sucesso'] = 'Tarefa atualizada com sucesso!';
        } else {
            $_SESSION['flash_erro'] = 'Erro ao atualizar a tarefa.';
        }

        header('Location: index.php?route=tarefas');
        exit;
    }

    public function concluir(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $usuarioId = (int) $_SESSION['usuario_id'];

        if ($this->tarefaModel->concluir($id, $usuarioId)) {
            $_SESSION['flash_sucesso'] = 'Tarefa marcada como concluída!';
        }

        $origem = $_GET['origem'] ?? 'dashboard';
        header("Location: index.php?route={$origem}");
        exit;
    }

    public function excluir(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $usuarioId = (int) $_SESSION['usuario_id'];

        if ($this->tarefaModel->excluir($id, $usuarioId)) {
            $_SESSION['flash_sucesso'] = 'Tarefa excluída com sucesso!';
        } else {
            $_SESSION['flash_erro'] = 'Não foi possível excluir a tarefa.';
        }

        $origem = $_GET['origem'] ?? 'tarefas';
        header("Location: index.php?route={$origem}");
        exit;
    }
}