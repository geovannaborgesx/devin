<?php
/**
 * CRUD de Equipes
 */
session_start();
header('Content-Type: application/json');

require_once 'conexao/conexao.php';

$action = $_GET['action'] ?? $_POST['action'] ?? 'listar';

try {
    switch ($action) {
        case 'listar':
            $stmt = $pdo->query("SELECT e.*, COUNT(a.id) as total_alunos
                FROM equipes e
                LEFT JOIN alunos a ON a.serie = e.serie AND a.turma = e.turma AND a.modalidade = e.modalidade
                GROUP BY e.id
                ORDER BY e.serie, e.turma, e.modalidade");
            $equipes = $stmt->fetchAll();
            echo json_encode(['sucesso' => true, 'equipes' => $equipes]);
            break;

        case 'criar':
            $nome = trim($_POST['nome'] ?? '');
            $serie = trim($_POST['serie'] ?? '');
            $turma = trim($_POST['turma'] ?? '');
            $modalidade = trim($_POST['modalidade'] ?? '');

            if (empty($nome) || empty($serie) || empty($turma) || empty($modalidade)) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'Todos os campos sao obrigatorios!']);
                exit;
            }

            $stmt = $pdo->prepare("INSERT INTO equipes (nome, serie, turma, modalidade) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nome, $serie, $turma, $modalidade]);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Equipe criada com sucesso!', 'id' => $pdo->lastInsertId()]);
            break;

        case 'excluir':
            $id = intval($_POST['id'] ?? 0);
            $stmt = $pdo->prepare("DELETE FROM equipes WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Equipe excluida!']);
            break;

        default:
            echo json_encode(['sucesso' => false, 'mensagem' => 'Acao invalida']);
    }
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro: ' . $e->getMessage()]);
}
