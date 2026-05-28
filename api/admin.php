<?php
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'funcionarios':
        requireAdmin();
        $stmt = $pdo->prepare('SELECT id, nome, email, telefone, cpf, cargo, departamento, salario_bruto, data_admissao, role, ativo FROM funcionarios ORDER BY nome ASC');
        $stmt->execute();
        jsonResponse(['funcionarios' => $stmt->fetchAll()]);
        break;

    case 'funcionario':
        requireAdmin();
        $id = $_GET['id'] ?? 0;
        $stmt = $pdo->prepare('SELECT id, nome, email, telefone, cpf, cargo, departamento, salario_bruto, vale_transporte, vale_alimentacao, data_admissao, role, ativo FROM funcionarios WHERE id = ?');
        $stmt->execute([$id]);
        $func = $stmt->fetch();
        if (!$func) jsonResponse(['error' => 'Funcionario nao encontrado'], 404);
        jsonResponse(['funcionario' => $func]);
        break;

    case 'atualizar-funcionario':
        if ($method !== 'POST') jsonResponse(['error' => 'Metodo nao permitido'], 405);
        requireAdmin();
        $data = getInput();
        $id = $data['id'] ?? 0;

        $stmt = $pdo->prepare('UPDATE funcionarios SET nome = ?, email = ?, telefone = ?, cargo = ?, departamento = ?, salario_bruto = ?, vale_transporte = ?, vale_alimentacao = ?, role = ?, ativo = ? WHERE id = ?');
        $stmt->execute([
            $data['nome'], $data['email'], $data['telefone'],
            $data['cargo'], $data['departamento'],
            $data['salario_bruto'], $data['vale_transporte'] ?? 0,
            $data['vale_alimentacao'] ?? 0, $data['role'] ?? 'funcionario',
            $data['ativo'] ?? 1, $id
        ]);

        jsonResponse(['success' => true, 'message' => 'Funcionario atualizado']);
        break;

    case 'desempenho':
        requireAdmin();
        $ano = $_GET['ano'] ?? date('Y');
        $stmt = $pdo->prepare('SELECT * FROM desempenho_empresa WHERE ano = ? ORDER BY mes ASC');
        $stmt->execute([$ano]);
        $dados = $stmt->fetchAll();

        $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM funcionarios WHERE ativo = 1');
        $stmt->execute();
        $totalFunc = $stmt->fetch()['total'];

        jsonResponse(['desempenho' => $dados, 'total_funcionarios' => $totalFunc, 'ano' => $ano]);
        break;

    case 'dashboard':
        requireAdmin();
        $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM funcionarios WHERE ativo = 1');
        $stmt->execute();
        $totalFunc = $stmt->fetch()['total'];

        $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM registros_ponto WHERE data = ?');
        $stmt->execute([date('Y-m-d')]);
        $pontosHoje = $stmt->fetch()['total'];

        $stmt = $pdo->prepare('SELECT SUM(salario_bruto) as total FROM funcionarios WHERE ativo = 1');
        $stmt->execute();
        $folhaTotal = $stmt->fetch()['total'] ?? 0;

        $stmt = $pdo->prepare('SELECT COUNT(*) as total FROM mensagens_chat WHERE lida = 0');
        $stmt->execute();
        $msgsNaoLidas = $stmt->fetch()['total'];

        jsonResponse([
            'total_funcionarios' => $totalFunc,
            'pontos_hoje' => $pontosHoje,
            'folha_total' => $folhaTotal,
            'mensagens_nao_lidas' => $msgsNaoLidas
        ]);
        break;

    case 'salvar-desempenho':
        if ($method !== 'POST') jsonResponse(['error' => 'Metodo nao permitido'], 405);
        requireAdmin();
        $data = getInput();

        $stmt = $pdo->prepare('INSERT OR REPLACE INTO desempenho_empresa (mes, ano, receita, despesas, lucro, num_funcionarios) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([
            $data['mes'], $data['ano'], $data['receita'],
            $data['despesas'], $data['receita'] - $data['despesas'],
            $data['num_funcionarios']
        ]);

        jsonResponse(['success' => true]);
        break;

    default:
        jsonResponse(['error' => 'Acao nao encontrada'], 404);
}
