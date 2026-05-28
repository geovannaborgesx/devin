<?php
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'listar':
        $userId = requireAuth();
        $funcId = $_GET['funcionario_id'] ?? $userId;
        $ano = $_GET['ano'] ?? date('Y');

        if ($funcId != $userId && $_SESSION['role'] !== 'admin') {
            jsonResponse(['error' => 'Acesso negado'], 403);
        }

        $stmt = $pdo->prepare('SELECT fp.*, f.nome as funcionario_nome FROM folha_pagamento fp JOIN funcionarios f ON fp.funcionario_id = f.id WHERE fp.funcionario_id = ? AND fp.ano = ? ORDER BY fp.mes ASC');
        $stmt->execute([$funcId, $ano]);
        $folhas = $stmt->fetchAll();

        $stmt = $pdo->prepare('SELECT nome, cargo, departamento, salario_bruto, data_admissao FROM funcionarios WHERE id = ?');
        $stmt->execute([$funcId]);
        $func = $stmt->fetch();

        jsonResponse(['folhas' => $folhas, 'funcionario' => $func, 'ano' => $ano]);
        break;

    case 'detalhes':
        $userId = requireAuth();
        $id = $_GET['id'] ?? 0;

        $stmt = $pdo->prepare('SELECT fp.*, f.nome as funcionario_nome, f.cargo, f.departamento FROM folha_pagamento fp JOIN funcionarios f ON fp.funcionario_id = f.id WHERE fp.id = ?');
        $stmt->execute([$id]);
        $folha = $stmt->fetch();

        if (!$folha) jsonResponse(['error' => 'Folha nao encontrada'], 404);

        if ($folha['funcionario_id'] != $userId && $_SESSION['role'] !== 'admin') {
            jsonResponse(['error' => 'Acesso negado'], 403);
        }

        jsonResponse(['folha' => $folha]);
        break;

    case 'gerar':
        requireAdmin();
        $data = getInput();
        $funcId = $data['funcionario_id'] ?? 0;
        $mes = $data['mes'] ?? date('n');
        $ano = $data['ano'] ?? date('Y');

        $stmt = $pdo->prepare('SELECT * FROM funcionarios WHERE id = ?');
        $stmt->execute([$funcId]);
        $func = $stmt->fetch();
        if (!$func) jsonResponse(['error' => 'Funcionario nao encontrado'], 404);

        $salario = floatval($func['salario_bruto']);
        $vt = floatval($func['vale_transporte']);
        $va = floatval($func['vale_alimentacao']);
        $inss = calcularINSS($salario);
        $irrf = calcularIRRF($salario, $inss);

        $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM registros_ponto WHERE funcionario_id = ? AND strftime(\'%m\', data) = ? AND strftime(\'%Y\', data) = ? AND is_hora_extra = 1');
        $stmt->execute([$funcId, str_pad($mes, 2, '0', STR_PAD_LEFT), strval($ano)]);
        $horasExtra = $stmt->fetch()['total'] ?? 0;
        $valorHoraExtra = ($salario / 220) * 1.5 * $horasExtra * 8;

        $liquido = $salario + $valorHoraExtra - $inss - $irrf - $vt - $va;

        $stmt = $pdo->prepare('INSERT OR REPLACE INTO folha_pagamento (funcionario_id, mes, ano, salario_bruto, inss, irrf, vale_transporte, vale_alimentacao, horas_extras_valor, salario_liquido) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$funcId, $mes, $ano, $salario, $inss, $irrf, $vt, $va, $valorHoraExtra, $liquido]);

        jsonResponse(['success' => true, 'message' => 'Folha de pagamento gerada']);
        break;

    default:
        jsonResponse(['error' => 'Acao nao encontrada'], 404);
}

function calcularINSS($salario) {
    if ($salario <= 1412.00) return round($salario * 0.075, 2);
    if ($salario <= 2666.68) return round(105.90 + ($salario - 1412.00) * 0.09, 2);
    if ($salario <= 4000.03) return round(218.82 + ($salario - 2666.68) * 0.12, 2);
    if ($salario <= 7786.02) return round(378.82 + ($salario - 4000.03) * 0.14, 2);
    return 908.86;
}

function calcularIRRF($salario, $inss) {
    $base = $salario - $inss;
    if ($base <= 2259.20) return 0;
    if ($base <= 2826.65) return round($base * 0.075 - 169.44, 2);
    if ($base <= 3751.05) return round($base * 0.15 - 381.44, 2);
    if ($base <= 4664.68) return round($base * 0.225 - 662.77, 2);
    return round($base * 0.275 - 896.00, 2);
}
