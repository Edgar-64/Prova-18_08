<?php
session_start();
require 'conexao.php';

// Recebe o dado do JavaScript
$input = json_decode(file_get_contents('php://input'), true);
$hash_enviado = trim($input['nfc_hash'] ?? ''); // trim remove espaços extras

// Pega o ID da sessão temporária
$usuario_id = $_SESSION['temp_usuario_id'] ?? null;

if (!$usuario_id) {
    echo json_encode(['sucesso' => false, 'erro' => 'Sessão inválida']);
    exit;
}

// Busca o hash cadastrado no banco para esse usuário
$stmt = $pdo->prepare("SELECT nfc_hash FROM usuarios WHERE id = ?");
$stmt->execute([$usuario_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Compara o que veio do Arduino com o que está no banco
// Nota: O trim() ajuda a evitar erros de espaços em branco
if ($usuario && trim($usuario['nfc_hash']) == $hash_enviado) {
    $_SESSION['usuario_id'] = $usuario_id;
    unset($_SESSION['temp_usuario_id']);
    echo json_encode(['sucesso' => true]);
} else {
    // Isso vai te mostrar exatamente o que o PHP comparou
    echo json_encode([
        'sucesso' => false, 
        'erro' => "Banco tem: [" . ($usuario['nfc_hash'] ?? 'VAZIO') . "] | Celular mandou: [$hash_enviado]"
    ]);
}
?>