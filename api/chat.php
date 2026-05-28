<?php
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'enviar':
        if ($method !== 'POST') jsonResponse(['error' => 'Metodo nao permitido'], 405);
        $userId = requireAuth();
        $data = getInput();

        if (empty($data['destinatario_id']) || empty($data['mensagem'])) {
            jsonResponse(['error' => 'Destinatario e mensagem sao obrigatorios'], 400);
        }

        $stmt = $pdo->prepare('INSERT INTO mensagens_chat (remetente_id, destinatario_id, mensagem) VALUES (?, ?, ?)');
        $stmt->execute([$userId, $data['destinatario_id'], $data['mensagem']]);

        jsonResponse(['success' => true, 'id' => $pdo->lastInsertId()], 201);
        break;

    case 'listar':
        $userId = requireAuth();
        $outroId = $_GET['outro_id'] ?? 0;

        $stmt = $pdo->prepare('SELECT mc.*, fr.nome as remetente_nome, fd.nome as destinatario_nome FROM mensagens_chat mc JOIN funcionarios fr ON mc.remetente_id = fr.id JOIN funcionarios fd ON mc.destinatario_id = fd.id WHERE (mc.remetente_id = ? AND mc.destinatario_id = ?) OR (mc.remetente_id = ? AND mc.destinatario_id = ?) ORDER BY mc.created_at ASC');
        $stmt->execute([$userId, $outroId, $outroId, $userId]);
        $mensagens = $stmt->fetchAll();

        $stmt = $pdo->prepare('UPDATE mensagens_chat SET lida = 1 WHERE destinatario_id = ? AND remetente_id = ?');
        $stmt->execute([$userId, $outroId]);

        jsonResponse(['mensagens' => $mensagens]);
        break;

    case 'contatos':
        $userId = requireAuth();

        if ($_SESSION['role'] === 'admin') {
            $stmt = $pdo->prepare('SELECT id, nome, cargo, departamento FROM funcionarios WHERE id != ? AND ativo = 1 ORDER BY nome');
            $stmt->execute([$userId]);
        } else {
            $stmt = $pdo->prepare('SELECT id, nome, cargo, departamento FROM funcionarios WHERE role = ? AND ativo = 1 ORDER BY nome');
            $stmt->execute(['admin']);
        }

        $contatos = $stmt->fetchAll();

        foreach ($contatos as &$c) {
            $stmt2 = $pdo->prepare('SELECT COUNT(*) as total FROM mensagens_chat WHERE remetente_id = ? AND destinatario_id = ? AND lida = 0');
            $stmt2->execute([$c['id'], $userId]);
            $c['nao_lidas'] = $stmt2->fetch()['total'];
        }

        jsonResponse(['contatos' => $contatos]);
        break;

    default:
        jsonResponse(['error' => 'Acao nao encontrada'], 404);
}
