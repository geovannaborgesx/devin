<?php
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        if ($method !== 'POST') jsonResponse(['error' => 'Metodo nao permitido'], 405);
        $data = getInput();

        $required = ['nome', 'email', 'telefone', 'cpf', 'senha'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                jsonResponse(['error' => "Campo '$field' e obrigatorio"], 400);
            }
        }

        $cpf = preg_replace('/[^0-9]/', '', $data['cpf']);
        if (strlen($cpf) !== 11) {
            jsonResponse(['error' => 'CPF invalido'], 400);
        }

        $stmt = $pdo->prepare('SELECT id FROM funcionarios WHERE email = ? OR cpf = ?');
        $stmt->execute([$data['email'], $data['cpf']]);
        if ($stmt->fetch()) {
            jsonResponse(['error' => 'Email ou CPF ja cadastrado'], 409);
        }

        $senha_hash = password_hash($data['senha'], PASSWORD_DEFAULT);

        $stmt = $pdo->prepare('INSERT INTO funcionarios (nome, email, telefone, cpf, senha, cargo, departamento, salario_bruto, vale_transporte, vale_alimentacao) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['nome'],
            $data['email'],
            $data['telefone'],
            $data['cpf'],
            $senha_hash,
            $data['cargo'] ?? '',
            $data['departamento'] ?? '',
            $data['salario_bruto'] ?? 0,
            $data['vale_transporte'] ?? 0,
            $data['vale_alimentacao'] ?? 0
        ]);

        $id = $pdo->lastInsertId();

        if (!empty($data['salario_bruto']) && $data['salario_bruto'] > 0) {
            $salario = floatval($data['salario_bruto']);
            $vt = floatval($data['vale_transporte'] ?? 0);
            $va = floatval($data['vale_alimentacao'] ?? 0);
            $inss = calcularINSS($salario);
            $irrf = calcularIRRF($salario, $inss);
            $liquido = $salario - $inss - $irrf - $vt - $va;

            $currentMonth = intval(date('n'));
            $currentYear = intval(date('Y'));

            for ($m = $currentMonth; $m <= 12; $m++) {
                $stmt = $pdo->prepare('INSERT OR IGNORE INTO folha_pagamento (funcionario_id, mes, ano, salario_bruto, inss, irrf, vale_transporte, vale_alimentacao, salario_liquido) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$id, $m, $currentYear, $salario, $inss, $irrf, $vt, $va, $liquido]);
            }
        }

        jsonResponse(['success' => true, 'message' => 'Funcionario cadastrado com sucesso', 'id' => $id], 201);
        break;

    case 'login':
        if ($method !== 'POST') jsonResponse(['error' => 'Metodo nao permitido'], 405);
        $data = getInput();

        if (empty($data['email']) || empty($data['senha'])) {
            jsonResponse(['error' => 'Email e senha sao obrigatorios'], 400);
        }

        $stmt = $pdo->prepare('SELECT * FROM funcionarios WHERE email = ? AND ativo = 1');
        $stmt->execute([$data['email']]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($data['senha'], $user['senha'])) {
            jsonResponse(['error' => 'Email ou senha incorretos'], 401);
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['nome'] = $user['nome'];

        unset($user['senha']);
        jsonResponse(['success' => true, 'user' => $user]);
        break;

    case 'admin-login':
        if ($method !== 'POST') jsonResponse(['error' => 'Metodo nao permitido'], 405);
        $data = getInput();

        if (empty($data['id']) || empty($data['senha'])) {
            jsonResponse(['error' => 'ID e senha sao obrigatorios'], 400);
        }

        $stmt = $pdo->prepare('SELECT * FROM funcionarios WHERE id = ? AND role = ? AND ativo = 1');
        $stmt->execute([$data['id'], 'admin']);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($data['senha'], $admin['senha'])) {
            jsonResponse(['error' => 'ID ou senha incorretos'], 401);
        }

        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['role'] = 'admin';
        $_SESSION['nome'] = $admin['nome'];

        unset($admin['senha']);
        jsonResponse(['success' => true, 'user' => $admin]);
        break;

    case 'logout':
        session_destroy();
        jsonResponse(['success' => true, 'message' => 'Logout realizado']);
        break;

    case 'me':
        $userId = requireAuth();
        $stmt = $pdo->prepare('SELECT id, nome, email, telefone, cpf, cargo, departamento, salario_bruto, role, data_admissao FROM funcionarios WHERE id = ?');
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        jsonResponse(['user' => $user]);
        break;

    default:
        jsonResponse(['error' => 'Acao nao encontrada'], 404);
}

function calcularINSS($salario) {
    if ($salario <= 1412.00) return $salario * 0.075;
    if ($salario <= 2666.68) return 105.90 + ($salario - 1412.00) * 0.09;
    if ($salario <= 4000.03) return 218.82 + ($salario - 2666.68) * 0.12;
    if ($salario <= 7786.02) return 378.82 + ($salario - 4000.03) * 0.14;
    return 908.86;
}

function calcularIRRF($salario, $inss) {
    $base = $salario - $inss;
    if ($base <= 2259.20) return 0;
    if ($base <= 2826.65) return $base * 0.075 - 169.44;
    if ($base <= 3751.05) return $base * 0.15 - 381.44;
    if ($base <= 4664.68) return $base * 0.225 - 662.77;
    return $base * 0.275 - 896.00;
}
