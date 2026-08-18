<?php
session_start();
require 'conexao.php';

$erroLogin = '';
$sucessoCadastro = '';
$erroCadastro = '';

// Identifica qual formulário foi enviado usando um campo oculto (acao)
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
                // Sucesso no login e senha: Salva a sessão temporária e vai para o NFC
                $_SESSION['temp_usuario_id'] = $usuario['id'];
                header("Location: verificacao_nfc.php");
                exit;
            } else {
                $erroLogin = "E-mail ou senha incorretos.";
            }
        } else {
            $erroLogin = "Preencha todos os campos para login.";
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
                $sucessoCadastro = "Cadastro realizado com sucesso! Faça o login ao lado.";
            } catch (PDOException $e) {
                $erroCadastro = "Erro: Este e-mail já está cadastrado.";
            }
        } else {
            $erroCadastro = "Preencha todos os campos para cadastro.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login e Cadastro</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f9; margin: 0; }
        .container { display: flex; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); gap: 40px; }
        .form-box { width: 250px; }
        h2 { margin-top: 0; }
        input { width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .erro { color: red; font-size: 14px; }
        .sucesso { color: green; font-size: 14px; }
    </style>
</head>
<body>

    <div class="container">
        <!-- Formulário de Login -->
        <div class="form-box">
            <h2>Login</h2>
            <?php if (!empty($erroLogin)) echo "<p class='erro'>$erroLogin</p>"; ?>
            <form method="POST">
                <input type="hidden" name="acao" value="login">
                <label>E-mail:</label>
                <input type="email" name="email" required>
                
                <label>Senha:</label>
                <input type="password" name="senha" required>
                
                <button type="submit">Entrar</button>
            </form>
        </div>

        <hr style="border: 0; border-left: 1px solid #ccc;">

        <!-- Formulário de Cadastro -->
        <div class="form-box">
            <h2>Cadastro</h2>
            <?php 
                if (!empty($erroCadastro)) echo "<p class='erro'>$erroCadastro</p>"; 
                if (!empty($sucessoCadastro)) echo "<p class='sucesso'>$sucessoCadastro</p>"; 
            ?>
            <form method="POST">
                <input type="hidden" name="acao" value="cadastro">
                <label>E-mail:</label>
                <input type="email" name="email" required>
                
                <label>Senha:</label>
                <input type="password" name="senha" required>
                
                <button type="submit">Cadastrar</button>
            </form>
        </div>
    </div>

</body>
</html>