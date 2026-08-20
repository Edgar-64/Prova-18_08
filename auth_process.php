<?php
session_start();
require 'conexao.php';

// Inicializa variáveis de controle de sessão
$_SESSION['erro'] = '';
$_SESSION['sucesso'] = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $acao = $_POST['acao'] ?? '';

    // LÓGICA DE LOGIN
    if ($acao == 'login') {
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';

        if (!empty($email) && !empty($senha)) {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($senha, $usuario['senha'])) {
                $_SESSION['temp_usuario_id'] = $usuario['id'];
                header("Location: verificacao_nfc.php");
                exit;
            } else {
                $_SESSION['erro'] = "E-mail ou senha incorretos.";
            }
        } else {
            $_SESSION['erro'] = "Preencha todos os campos para login.";
        }
    }

    // LÓGICA DE CADASTRO
    if ($acao == 'cadastro') {
        $email = $_POST['email'] ?? '';
        $senha = $_POST['senha'] ?? '';

        if (!empty($email) && !empty($senha)) {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (email, senha) VALUES (?, ?)");
            try {
                $stmt->execute([$email, $senhaHash]);
                $_SESSION['sucesso'] = "Cadastro realizado com sucesso! Faça o login ao lado.";
            } catch (PDOException $e) {
                $_SESSION['erro'] = "Erro: Este e-mail já está cadastrado.";
            }
        } else {
            $_SESSION['erro'] = "Preencha todos os campos para cadastro.";
        }
    }
}
// Redireciona de volta para o formulário após processar
header("Location: index.php");
exit;