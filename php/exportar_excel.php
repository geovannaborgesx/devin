<?php
/**
 * Exportar alunos para Excel (CSV)
 */
session_start();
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

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="alunos_jogos_escolares_' . date('Y-m-d') . '.csv"');

    $output = fopen('php://output', 'w');

    fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

    fputcsv($output, ['ID', 'Nome', 'Idade', 'Serie', 'Turma', 'Genero', 'Modalidade', 'Dia do Jogo', 'Data de Cadastro'], ';');

    foreach ($alunos as $aluno) {
        fputcsv($output, [
            $aluno['id'],
            $aluno['nome'],
            $aluno['idade'],
            $aluno['serie'],
            $aluno['turma'],
            $aluno['genero'],
            $aluno['modalidade'],
            $aluno['dia_jogo'],
            date('d/m/Y H:i', strtotime($aluno['data_cadastro']))
        ], ';');
    }

    fclose($output);
} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro na exportacao: ' . $e->getMessage()]);
}
