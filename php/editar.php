<?php
/**
 * Editar aluno existente
 */
session_start();
header('Content-Type: application/json');

require_once 'conexao/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Metodo nao permitido']);
    exit;
}

$id = intval($_POST['id'] ?? 0);
$nome = trim($_POST['nome'] ?? '');
$idade = intval($_POST['idade'] ?? 0);
$serie = trim($_POST['serie'] ?? '');
$turma = trim($_POST['turma'] ?? '');
$genero = trim($_POST['genero'] ?? '');
$modalidade = trim($_POST['modalidade'] ?? '');
$dia_jogo = trim($_POST['dia_jogo'] ?? '');

if ($id <= 0 || empty($nome) || $idade <= 0 || empty($serie) || empty($turma) || empty($genero) || empty($modalidade) || empty($dia_jogo)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Todos os campos sao obrigatorios!']);
    exit;
}

try {
    $stmt = $pdo->prepare("UPDATE alunos SET nome=?, idade=?, serie=?, turma=?, genero=?, modalidade=?, dia_jogo=? WHERE id=?");
    $stmt->execute([$nome, $idade, $serie, $turma, $genero, $modalidade, $dia_jogo, $id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode(['sucesso' => true, 'mensagem' => 'Aluno atualizado com sucesso!']);
    } else {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Nenhuma alteracao realizada ou aluno nao encontrado.']);
    }
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao editar: ' . $e->getMessage()]);
}
