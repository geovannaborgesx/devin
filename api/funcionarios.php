<?php
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'perfil':
        $userId = requireAuth();
        $stmt = $pdo->prepare('SELECT id, nome, email, telefone, cpf, cargo, departamento, salario_bruto, data_admissao, role FROM funcionarios WHERE id = ?');
        $stmt->execute([$userId]);
        $func = $stmt->fetch();
        if (!$func) jsonResponse(['error' => 'Funcionario nao encontrado'], 404);
        jsonResponse(['funcionario' => $func]);
        break;

    case 'atualizar-perfil':
        if ($method !== 'POST') jsonResponse(['error' => 'Metodo nao permitido'], 405);
        $userId = requireAuth();
        $data = getInput();

        $fields = [];
        $values = [];

        if (!empty($data['nome'])) { $fields[] = 'nome = ?'; $values[] = $data['nome']; }
        if (!empty($data['telefone'])) { $fields[] = 'telefone = ?'; $values[] = $data['telefone']; }
        if (!empty($data['email'])) { $fields[] = 'email = ?'; $values[] = $data['email']; }

        if (!empty($data['senha_atual']) && !empty($data['nova_senha'])) {
            $stmt = $pdo->prepare('SELECT senha FROM funcionarios WHERE id = ?');
            $stmt->execute([$userId]);
            $current = $stmt->fetch();
            if (!password_verify($data['senha_atual'], $current['senha'])) {
                jsonResponse(['error' => 'Senha atual incorreta'], 400);
            }
            $fields[] = 'senha = ?';
            $values[] = password_hash($data['nova_senha'], PASSWORD_DEFAULT);
        }

        if (empty($fields)) {
            jsonResponse(['error' => 'Nenhum campo para atualizar'], 400);
        }

        $values[] = $userId;
        $stmt = $pdo->prepare('UPDATE funcionarios SET ' . implode(', ', $fields) . ' WHERE id = ?');
        $stmt->execute($values);

        jsonResponse(['success' => true, 'message' => 'Perfil atualizado']);
        break;

    default:
        jsonResponse(['error' => 'Acao nao encontrada'], 404);
}
