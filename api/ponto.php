<?php
require_once __DIR__ . '/../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'registrar':
        if ($method !== 'POST') jsonResponse(['error' => 'Metodo nao permitido'], 405);
        $userId = requireAuth();
        $data = getInput();

        $date = $data['data'] ?? date('Y-m-d');
        $horaEntrada = $data['hora_entrada'] ?? null;
        $horaSaida = $data['hora_saida'] ?? null;

        $stmt = $pdo->prepare('SELECT id FROM feriados WHERE data = ?');
        $stmt->execute([$date]);
        $isFeriado = $stmt->fetch();

        $dayOfWeek = date('N', strtotime($date));
        $isWeekend = ($dayOfWeek >= 6);
        $isHoraExtra = $isFeriado || $isWeekend ? 1 : 0;

        $stmt = $pdo->prepare('SELECT id FROM registros_ponto WHERE funcionario_id = ? AND data = ?');
        $stmt->execute([$userId, $date]);
        $existing = $stmt->fetch();

        if ($existing) {
            $stmt = $pdo->prepare('UPDATE registros_ponto SET hora_entrada = COALESCE(?, hora_entrada), hora_saida = COALESCE(?, hora_saida), is_hora_extra = ?, observacao = ? WHERE id = ?');
            $stmt->execute([$horaEntrada, $horaSaida, $isHoraExtra, $data['observacao'] ?? '', $existing['id']]);
            jsonResponse(['success' => true, 'message' => 'Ponto atualizado']);
        } else {
            $stmt = $pdo->prepare('INSERT INTO registros_ponto (funcionario_id, data, hora_entrada, hora_saida, is_hora_extra, observacao) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$userId, $date, $horaEntrada, $horaSaida, $isHoraExtra, $data['observacao'] ?? '']);
            jsonResponse(['success' => true, 'message' => 'Ponto registrado'], 201);
        }
        break;

    case 'listar':
        $userId = requireAuth();
        $funcId = $_GET['funcionario_id'] ?? $userId;
        $mes = $_GET['mes'] ?? date('n');
        $ano = $_GET['ano'] ?? date('Y');

        if ($funcId != $userId && $_SESSION['role'] !== 'admin') {
            $stmt = $pdo->prepare('SELECT role FROM funcionarios WHERE id = ?');
            $stmt->execute([$userId]);
            $u = $stmt->fetch();
            if (!in_array($u['role'] ?? '', ['admin', 'rh', 'coordenacao'])) {
                jsonResponse(['error' => 'Acesso negado'], 403);
            }
        }

        $startDate = sprintf('%04d-%02d-01', $ano, $mes);
        $endDate = sprintf('%04d-%02d-%02d', $ano, $mes, cal_days_in_month(CAL_GREGORIAN, $mes, $ano));

        $stmt = $pdo->prepare('SELECT rp.*, f.nome as funcionario_nome FROM registros_ponto rp JOIN funcionarios f ON rp.funcionario_id = f.id WHERE rp.funcionario_id = ? AND rp.data BETWEEN ? AND ? ORDER BY rp.data ASC');
        $stmt->execute([$funcId, $startDate, $endDate]);
        $registros = $stmt->fetchAll();

        jsonResponse(['registros' => $registros, 'mes' => $mes, 'ano' => $ano]);
        break;

    case 'calendario':
        $userId = requireAuth();
        $funcId = $_GET['funcionario_id'] ?? $userId;
        $ano = $_GET['ano'] ?? date('Y');

        $stmt = $pdo->prepare('SELECT data FROM registros_ponto WHERE funcionario_id = ? AND strftime(\'%Y\', data) = ? AND hora_entrada IS NOT NULL');
        $stmt->execute([$funcId, strval($ano)]);
        $diasTrabalhados = array_column($stmt->fetchAll(), 'data');

        $stmt = $pdo->prepare('SELECT data, descricao FROM feriados WHERE strftime(\'%Y\', data) = ?');
        $stmt->execute([strval($ano)]);
        $feriados = $stmt->fetchAll();

        jsonResponse([
            'dias_trabalhados' => $diasTrabalhados,
            'feriados' => $feriados,
            'ano' => $ano
        ]);
        break;

    case 'feriados':
        $ano = $_GET['ano'] ?? date('Y');
        $stmt = $pdo->prepare('SELECT * FROM feriados WHERE strftime(\'%Y\', data) = ?');
        $stmt->execute([strval($ano)]);
        jsonResponse(['feriados' => $stmt->fetchAll()]);
        break;

    default:
        jsonResponse(['error' => 'Acao nao encontrada'], 404);
}
