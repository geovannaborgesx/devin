<?php
/**
 * Buscar aluno por ID
 */
session_start();
header('Content-Type: application/json');

require_once 'conexao/conexao.php';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'ID invalido!']);
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT * FROM alunos WHERE id = ?");
    $stmt->execute([$id]);
    $aluno = $stmt->fetch();

    if ($aluno) {
        echo json_encode(['sucesso' => true, 'aluno' => $aluno]);
    } else {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Aluno nao encontrado.']);
    }
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro: ' . $e->getMessage()]);
}
