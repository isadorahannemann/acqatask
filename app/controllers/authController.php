<?php

namespace App\Controllers;

use App\Models\Usuario;

class AuthController
{
    private Usuario $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
    }

    public function exibirTelaAuth(): void
    {
        if (isset($_SESSION['usuario_id'])) {
            header('Location: index.php?route=dashboard');
            exit;
        }

        $erro = $_SESSION['flash_erro'] ?? null;
        $sucesso = $_SESSION['flash_sucesso'] ?? null;
        unset($_SESSION['flash_erro'], $_SESSION['flash_sucesso']);

        require __DIR__ . '/../Views/auth/loginCadastro.php';
    }

    public function registrar(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=login');
            exit;
        }

        $nome  = trim($_POST['nome'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if ($nome === '' || $email === '' || strlen($senha) < 6) {
            $_SESSION['flash_erro'] = 'Preencha todos os campos e use uma senha com pelo menos 6 caracteres.';
            header('Location: index.php?route=login');
            exit;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_erro'] = 'Informe um endereço de e-mail válido.';
            header('Location: index.php?route=login');
            exit;
        }

        $criado = $this->usuarioModel->cadastrar($nome, $email, $senha);

        if ($criado) {
            $_SESSION['flash_sucesso'] = 'Conta criada com sucesso! Faça seu login ao lado.';
        } else {
            $_SESSION['flash_erro'] = 'Este e-mail já está cadastrado no sistema.';
        }

        header('Location: index.php?route=login');
        exit;
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?route=login');
            exit;
        }

        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        $usuario = $this->usuarioModel->autenticar($email, $senha);

        if ($usuario) {
            $_SESSION['usuario_id']    = $usuario['id'];
            $_SESSION['usuario_nome']  = $usuario['nome'];
            $_SESSION['usuario_email'] = $usuario['email'];

            header('Location: index.php?route=dashboard');
            exit;
        }

        $_SESSION['flash_erro'] = 'E-mail ou senha inválidos.';
        header('Location: index.php?route=login');
        exit;
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
        header('Location: index.php?route=login');
        exit;
    }
}