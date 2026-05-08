<?php
/**
 * Gerar dados para exportacao PDF (via JavaScript)
 */
session_start();
header('Content-Type: application/json');

require_once 'conexao/conexao.php';

$serie = trim($_GET['serie'] ?? '');
$modalidade = trim($_GET['modalidade'] ?? '');

$sql = "SELECT id, nome, idade, serie, turma, genero, modalidade, dia_jogo, data_cadastro FROM alunos WHERE 1=1";
$params = [];

if (!empty($serie)) {
    $sql .= " AND serie = ?";
    $params[] = $serie;
}
if (!empty($modalidade)) {
    $sql .= " AND modalidade = ?";
    $params[] = $modalidade;
}

$sql .= " ORDER BY nome ASC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $alunos = $stmt->fetchAll();

    echo json_encode(['sucesso' => true, 'alunos' => $alunos]);
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro: ' . $e->getMessage()]);
}
