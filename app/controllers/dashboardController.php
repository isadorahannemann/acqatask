<?php

namespace App\Controllers;

use App\Models\Tarefa;
use App\Patterns\TodasTarefasStrategy;
use App\Patterns\TarefasPendentesStrategy;
use App\Patterns\TarefasAltaPrioridadeStrategy;
use App\Patterns\TarefasConcluidasStrategy;
use App\Patterns\TarefaFiltroStrategy;

class DashboardController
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
        $resumo   = $this->tarefaModel->obterResumo($usuarioId);
        $rotuloFiltro = $strategy->getTituloFiltro();

        $sucesso = $_SESSION['flash_sucesso'] ?? null;
        $erro    = $_SESSION['flash_erro'] ?? null;
        unset($_SESSION['flash_sucesso'], $_SESSION['flash_erro']);

        $paginaAtual = 'dashboard';
        require __DIR__ . '/../Views/dashboard/index.php';
    }
}