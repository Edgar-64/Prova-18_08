<?php
session_start();
require 'conexao.php';

$input = json_decode(file_get_contents('php://input'), true);
$hash_enviado = trim($input['nfc_hash'] ?? '');

$usuario_id = $_SESSION['temp_usuario_id'] ?? null;

if (!$usuario_id) {
    echo json_encode(['sucesso' => false, 'erro' => 'Sessão inválida']);
    exit;
}

// 1. Busca o hash cadastrado no banco
$stmt = $pdo->prepare("SELECT nfc_hash FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// 2. Compara as informações
if ($usuario && trim($usuario['nfc_hash']) == $hash_enviado) {
    
    // --- NOVO: Insere no histórico ---
    try {
        $sqlHistorico = "INSERT INTO historico (usuario_id, acao) VALUES (?, ?)";
        $stmtHist = $pdo->prepare($sqlHistorico);
        $stmtHist->execute([$usuario_id, 'Login via NFC 2FA']);
        
        // Finaliza a sessão de autenticação
        $_SESSION['usuario_id'] = $usuario_id;
        unset($_SESSION['temp_usuario_id']);
        
        echo json_encode(['sucesso' => true]);
        
    } catch (PDOException $e) {
        echo json_encode(['sucesso' => false, 'erro' => 'Erro ao salvar histórico: ' . $e->getMessage()]);
    }

} else {
    echo json_encode([
        'sucesso' => false, 
        'erro' => "Tag NFC incorreta ou não cadastrada para este usuário."
    ]);
}
?>