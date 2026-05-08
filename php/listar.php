<?php
/**
 * Listar alunos cadastrados com filtros e pesquisa
 */
session_start();
header('Content-Type: application/json');

require_once 'conexao/conexao.php';

$busca = trim($_GET['busca'] ?? '');
$serie = trim($_GET['serie'] ?? '');
$modalidade = trim($_GET['modalidade'] ?? '');
$genero = trim($_GET['genero'] ?? '');
$turma = trim($_GET['turma'] ?? '');

$sql = "SELECT * FROM alunos WHERE 1=1";
$params = [];

if (!empty($busca)) {
    $sql .= " AND nome LIKE ?";
    $params[] = "%$busca%";
}

if (!empty($serie)) {
    $sql .= " AND serie = ?";
    $params[] = $serie;
}

if (!empty($modalidade)) {
    $sql .= " AND modalidade = ?";
    $params[] = $modalidade;
}

if (!empty($genero)) {
    $sql .= " AND genero = ?";
    $params[] = $genero;
}

if (!empty($turma)) {
    $sql .= " AND turma = ?";
    $params[] = $turma;
}

$sql .= " ORDER BY data_cadastro DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $alunos = $stmt->fetchAll();

    echo json_encode(['sucesso' => true, 'alunos' => $alunos, 'total' => count($alunos)]);
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao listar: ' . $e->getMessage()]);
}
