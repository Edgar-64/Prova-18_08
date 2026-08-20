<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login e Cadastro</title>
    <style>
        body { font-family: Arial, sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background-color: #f4f4f9; margin: 0; }
        .container { display: flex; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); gap: 40px; }
        .form-box { width: 250px; }
        input { width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #007BFF; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .erro { color: red; font-size: 14px; }
        .sucesso { color: green; font-size: 14px; }
    </style>
</head>
<body>

<div class="container">
    <!-- Formulário de Login -->
    <div class="form-box">
        <h2>Login</h2>
        <?php if (!empty($_SESSION['erro'])) echo "<p class='erro'>{$_SESSION['erro']}</p>"; ?>
        <form action="auth_process.php" method="POST">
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
            if (!empty($_SESSION['erro'])) echo "<p class='erro'>{$_SESSION['erro']}</p>"; 
            if (!empty($_SESSION['sucesso'])) echo "<p class='sucesso'>{$_SESSION['sucesso']}</p>"; 
            // Limpa as mensagens após exibir
            session_unset(); 
        ?>
        <form action="auth_process.php" method="POST">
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