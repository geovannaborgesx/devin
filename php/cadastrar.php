<?php
/**
 * Cadastrar novo aluno
 */
session_start();
header('Content-Type: application/json');

require_once 'conexao/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Metodo nao permitido']);
    exit;
}

$nome = trim($_POST['nome'] ?? '');
$idade = intval($_POST['idade'] ?? 0);
$serie = trim($_POST['serie'] ?? '');
$turma = trim($_POST['turma'] ?? '');
$genero = trim($_POST['genero'] ?? '');
$modalidade = trim($_POST['modalidade'] ?? '');
$dia_jogo = trim($_POST['dia_jogo'] ?? '');

if (empty($nome) || $idade <= 0 || empty($serie) || empty($turma) || empty($genero) || empty($modalidade) || empty($dia_jogo)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Todos os campos sao obrigatorios!']);
    exit;
}

if ($idade < 9 || $idade > 18) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Idade deve estar entre 9 e 18 anos!']);
    exit;
}

$series_validas = ['6o Ano', '7o Ano', '8o Ano', '9o Ano'];
if (!in_array($serie, $series_validas)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Serie invalida!']);
    exit;
}

$turmas_validas = ['A', 'B'];
if (!in_array($turma, $turmas_validas)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Turma invalida!']);
    exit;
}

$generos_validos = ['Masculino', 'Feminino'];
if (!in_array($genero, $generos_validos)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Genero invalido!']);
    exit;
}

$modalidades_validas = ['Handebol Masculino', 'Handebol Feminino', 'Volei Misto'];
if (!in_array($modalidade, $modalidades_validas)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Modalidade invalida!']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO alunos (nome, idade, serie, turma, genero, modalidade, dia_jogo) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$nome, $idade, $serie, $turma, $genero, $modalidade, $dia_jogo]);

    echo json_encode([
        'sucesso' => true,
        'mensagem' => 'Aluno cadastrado com sucesso!',
        'id' => $pdo->lastInsertId()
    ]);
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao cadastrar: ' . $e->getMessage()]);
}
