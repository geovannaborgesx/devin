<?php
/**
 * CRUD de Resultados dos Jogos
 */
session_start();
header('Content-Type: application/json');

require_once 'conexao/conexao.php';

$action = $_GET['action'] ?? $_POST['action'] ?? 'listar';

try {
    switch ($action) {
        case 'listar':
            $stmt = $pdo->query("SELECT * FROM resultados ORDER BY data_jogo DESC, id DESC");
            $resultados = $stmt->fetchAll();
            echo json_encode(['sucesso' => true, 'resultados' => $resultados]);
            break;

        case 'criar':
            $equipe1 = trim($_POST['equipe1'] ?? '');
            $equipe2 = trim($_POST['equipe2'] ?? '');
            $modalidade = trim($_POST['modalidade'] ?? '');
            $serie = trim($_POST['serie'] ?? '');
            $data_jogo = trim($_POST['data_jogo'] ?? '');

            if (empty($equipe1) || empty($equipe2) || empty($modalidade) || empty($serie) || empty($data_jogo)) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'Todos os campos sao obrigatorios!']);
                exit;
            }

            $stmt = $pdo->prepare("INSERT INTO resultados (equipe1, equipe2, modalidade, serie, data_jogo) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$equipe1, $equipe2, $modalidade, $serie, $data_jogo]);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Jogo registrado com sucesso!']);
            break;

        case 'atualizar_placar':
            $id = intval($_POST['id'] ?? 0);
            $placar1 = intval($_POST['placar1'] ?? 0);
            $placar2 = intval($_POST['placar2'] ?? 0);
            $status = trim($_POST['status_jogo'] ?? 'finalizado');

            $stmt = $pdo->prepare("UPDATE resultados SET placar1=?, placar2=?, status_jogo=? WHERE id=?");
            $stmt->execute([$placar1, $placar2, $status, $id]);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Placar atualizado!']);
            break;

        case 'excluir':
            $id = intval($_POST['id'] ?? 0);
            $stmt = $pdo->prepare("DELETE FROM resultados WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['sucesso' => true, 'mensagem' => 'Resultado excluido!']);
            break;

        default:
            echo json_encode(['sucesso' => false, 'mensagem' => 'Acao invalida']);
    }
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro: ' . $e->getMessage()]);
}
