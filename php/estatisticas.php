<?php
/**
 * Estatisticas e dados para o dashboard
 */
session_start();
header('Content-Type: application/json');

require_once 'conexao/conexao.php';

try {
    $total = $pdo->query("SELECT COUNT(*) as total FROM alunos")->fetch()['total'];

    $porSerie = $pdo->query("SELECT serie, COUNT(*) as total FROM alunos GROUP BY serie ORDER BY serie")->fetchAll();

    $porModalidade = $pdo->query("SELECT modalidade, COUNT(*) as total FROM alunos GROUP BY modalidade ORDER BY modalidade")->fetchAll();

    $porGenero = $pdo->query("SELECT genero, COUNT(*) as total FROM alunos GROUP BY genero")->fetchAll();

    $porTurma = $pdo->query("SELECT serie, turma, COUNT(*) as total FROM alunos GROUP BY serie, turma ORDER BY serie, turma")->fetchAll();

    $porDiaJogo = $pdo->query("SELECT dia_jogo, COUNT(*) as total FROM alunos GROUP BY dia_jogo ORDER BY dia_jogo")->fetchAll();

    $ultimosCadastros = $pdo->query("SELECT * FROM alunos ORDER BY data_cadastro DESC LIMIT 5")->fetchAll();

    echo json_encode([
        'sucesso' => true,
        'total' => $total,
        'por_serie' => $porSerie,
        'por_modalidade' => $porModalidade,
        'por_genero' => $porGenero,
        'por_turma' => $porTurma,
        'por_dia_jogo' => $porDiaJogo,
        'ultimos_cadastros' => $ultimosCadastros
    ]);
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao buscar estatisticas: ' . $e->getMessage()]);
}
