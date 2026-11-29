<?php

namespace App\Patterns;

use PDO;

interface TarefaFiltroStrategy
{
    public function buscar(PDO $conn, int $usuarioId): array;
    public function getTituloFiltro(): string;
}

class TodasTarefasStrategy implements TarefaFiltroStrategy
{
    public function buscar(PDO $conn, int $usuarioId): array
    {
        $sql = "SELECT * FROM tarefas 
                WHERE usuario_id = :usuario_id 
                ORDER BY FIELD(status, 'Pendente', 'Em Andamento', 'Concluida'), 
                         FIELD(prioridade, 'Alta', 'Media', 'Baixa'), 
                         id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll();
    }

    public function getTituloFiltro(): string
    {
        return 'Todas as Tarefas';
    }
}

class TarefasPendentesStrategy implements TarefaFiltroStrategy
{
    public function buscar(PDO $conn, int $usuarioId): array
    {
        $sql = "SELECT * FROM tarefas 
                WHERE usuario_id = :usuario_id AND status != 'Concluida'
                ORDER BY FIELD(prioridade, 'Alta', 'Media', 'Baixa'), data_limite ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll();
    }

    public function getTituloFiltro(): string
    {
        return 'Tarefas Pendentes e em Andamento';
    }
}

class TarefasAltaPrioridadeStrategy implements TarefaFiltroStrategy
{
    public function buscar(PDO $conn, int $usuarioId): array
    {
        $sql = "SELECT * FROM tarefas 
                WHERE usuario_id = :usuario_id AND prioridade = 'Alta'
                ORDER BY status ASC, data_limite ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll();
    }

    public function getTituloFiltro(): string
    {
        return 'Prioridade Alta';
    }
}

class TarefasConcluidasStrategy implements TarefaFiltroStrategy
{
    public function buscar(PDO $conn, int $usuarioId): array
    {
        $sql = "SELECT * FROM tarefas 
                WHERE usuario_id = :usuario_id AND status = 'Concluida'
                ORDER BY id DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll();
    }

    public function getTituloFiltro(): string
    {
        return 'Tarefas Concluídas';
    }
}

/**
 * Contexto do padrão Strategy: seleciona e executa a estratégia ativa.
 */
class TarefaConsultaContext
{
    private TarefaFiltroStrategy $strategy;

    public function __construct(TarefaFiltroStrategy $strategy)
    {
        $this->strategy = $strategy;
    }

    public function setStrategy(TarefaFiltroStrategy $strategy): void
    {
        $this->strategy = $strategy;
    }

    public function executarConsulta(PDO $conn, int $usuarioId): array
    {
        return $this->strategy->buscar($conn, $usuarioId);
    }

    public function obterRotulo(): string
    {
        return $this->strategy->getTituloFiltro();
    }
}