<?php
/**
 * Excluir aluno
 */
session_start();
header('Content-Type: application/json');

require_once 'conexao/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Metodo nao permitido']);
    exit;
}

$id = intval($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'ID invalido!']);
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM alunos WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['sucesso' => true, 'mensagem' => 'Aluno excluido com sucesso!']);
    } else {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Aluno nao encontrado.']);
    }
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao excluir: ' . $e->getMessage()]);
}
