<?php
session_start();
require 'conexao.php'; // Conexão com o banco de dados

// Verifica se o usuário está logado
if (!isset($_SESSION['usuario_id'])) {
    header("Location: index.php");
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

// Busca o histórico deste usuário específico, ordenando do mais recente para o mais antigo
$stmt = $pdo->prepare("SELECT acao, data_evento FROM historico WHERE usuario_id = ? ORDER BY data_evento DESC");
$stmt->execute([$usuario_id]);
$historico = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        .sair { color: red; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <h2>Bem-vindo, <?php echo htmlspecialchars($_SESSION['usuario_email'] ?? 'Usuário'); ?>!</h2>
    <p><a class="sair" href="logout.php">Sair da Conta</a></p>

    <hr>

    <h3>Seu Histórico de Acessos</h3>

    <?php if (count($historico) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Ação realizada</th>
                    <th>Data e Hora</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($historico as $linha): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($linha['acao']); ?></td>
                        <td><?php echo htmlspecialchars($linha['data_evento']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Nenhum registro no histórico encontrado.</p>
    <?php endif; ?>

</body>
</html>