<?php

namespace App\Models;

use App\Config\Database;
use PDO;

class Usuario
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getInstance()->getConnection();
    }

    public function buscarPorEmail(string $email): ?array
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        return $usuario ?: null;
    }

    public function cadastrar(string $nome, string $email, string $senhaPlana): bool
    {
        if ($this->buscarPorEmail($email) !== null) {
            return false;
        }

        $senhaHash = password_hash($senhaPlana, PASSWORD_BCRYPT);

        $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (:nome, :email, :senha)";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute([
            ':nome'  => $nome,
            ':email' => $email,
            ':senha' => $senhaHash,
        ]);
    }

    public function autenticar(string $email, string $senhaPlana): ?array
    {
        $usuario = $this->buscarPorEmail($email);

        if ($usuario && password_verify($senhaPlana, $usuario['senha'])) {
            unset($usuario['senha']);
            return $usuario;
        }

        return null;
    }
}