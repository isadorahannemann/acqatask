<?php

namespace App\Models;

use App\Config\Database;
use App\Patterns\TarefaConsultaContext;
use App\Patterns\TarefaFiltroStrategy;
use PDO;

class Tarefa
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function listarComEstrategia(int $usuarioId, TarefaFiltroStrategy $strategy): array
    {
        $context = new TarefaConsultaContext($strategy);
        return $context->executarConsulta($this->conn, $usuarioId);
    }

    public function buscarPorId(int $id, int $usuarioId): ?array
    {
        $sql = "SELECT * FROM tarefas WHERE id = :id AND usuario_id = :usuario_id LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':id'         => $id,
            ':usuario_id' => $usuarioId,
        ]);
        $tarefa = $stmt->fetch();

        return $tarefa ?: null;
    }

    public function criar(array $dados): bool
    {
        $sql = "INSERT INTO tarefas (usuario_id, titulo, descricao, categoria, prioridade, status, data_limite)
                VALUES (:usuario_id, :titulo, :descricao, :categoria, :prioridade, :status, :data_limite)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':usuario_id'  => $dados['usuario_id'],
            ':titulo'      => $dados['titulo'],
            ':descricao'   => $dados['descricao'],
            ':categoria'   => $dados['categoria'],
            ':prioridade'  => $dados['prioridade'],
            ':status'      => $dados['status'],
            ':data_limite' => !empty($dados['data_limite']) ? $dados['data_limite'] : null,
        ]);
    }

    public function atualizar(int $id, int $usuarioId, array $dados): bool
    {
        $sql = "UPDATE tarefas 
                SET titulo = :titulo,
                    descricao = :descricao,
                    categoria = :categoria,
                    prioridade = :prioridade,
                    status = :status,
                    data_limite = :data_limite
                WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':titulo'      => $dados['titulo'],
            ':descricao'   => $dados['descricao'],
            ':categoria'   => $dados['categoria'],
            ':prioridade'  => $dados['prioridade'],
            ':status'      => $dados['status'],
            ':data_limite' => !empty($dados['data_limite']) ? $dados['data_limite'] : null,
            ':id'          => $id,
            ':usuario_id'  => $usuarioId,
        ]);
    }

    public function concluir(int $id, int $usuarioId): bool
    {
        $sql = "UPDATE tarefas SET status = 'Concluida' WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'         => $id,
            ':usuario_id' => $usuarioId,
        ]);
    }

    public function excluir(int $id, int $usuarioId): bool
    {
        $sql = "DELETE FROM tarefas WHERE id = :id AND usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':id'         => $id,
            ':usuario_id' => $usuarioId,
        ]);
    }

    public function obterResumo(int $usuarioId): array
    {
        $sql = "SELECT 
                    COUNT(*) AS total,
                    SUM(CASE WHEN status = 'Pendente' THEN 1 ELSE 0 END) AS pendentes,
                    SUM(CASE WHEN status = 'Em Andamento' THEN 1 ELSE 0 END) AS em_andamento,
                    SUM(CASE WHEN status = 'Concluida' THEN 1 ELSE 0 END) AS concluidas
                FROM tarefas
                WHERE usuario_id = :usuario_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':usuario_id' => $usuarioId]);
        $resumo = $stmt->fetch();

        return [
            'total'        => (int) ($resumo['total'] ?? 0),
            'pendentes'    => (int) ($resumo['pendentes'] ?? 0),
            'em_andamento' => (int) ($resumo['em_andamento'] ?? 0),
            'concluidas'   => (int) ($resumo['concluidas'] ?? 0),
        ];
    }
}