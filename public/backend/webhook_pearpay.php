<?php
require_once "config.php"; // conexão com o banco

// Recebe o JSON cru
$json = file_get_contents('php://input');

// Loga a entrada
file_put_contents('webhook_log.txt', date('Y-m-d H:i:s') . " - RECEBIDO pearpay: " . $json . PHP_EOL, FILE_APPEND);

// Decodifica JSON
$data = json_decode($json, true);

// Verifica se JSON é válido
if (json_last_error() !== JSON_ERROR_NONE) {
	http_response_code(400);
	echo json_encode(['status' => 'invalid json']);
	exit();
}

// Verifica estrutura mínima
if (!isset($data['data']['txId'], $data['data']['status'])) {
	http_response_code(400);
	echo json_encode(['status' => 'missing fields']);
	exit();
}

$txId = $data['data']['txId'];
$status = $data['data']['status'];
$webhookType = $data['data']['webhookType'] ?? null;

// Verifica se é do tipo RECEIVE e se foi liquidado
if ($webhookType !== 'RECEIVE' || $status !== 'LIQUIDATED') {
	http_response_code(200);
	echo json_encode(['status' => 'ignored']);
	exit();
}

// Consulta transação no banco de dados usando txId (você deve salvar esse campo na hora de criar a transação)
$sql = "SELECT cliente_id, status FROM transacoes WHERE codigo_transacao = ?";
$stmt = $conexao->prepare($sql);
$stmt->bind_param("s", $txId);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
	$clienteId = $row['cliente_id'];
	$statusTransacao = $row['status'];

	// Já processado?
	if ($statusTransacao === 'processado') {
		file_put_contents('webhook_log.txt', date('Y-m-d H:i:s') . " - Já processado: " . $txId . PHP_EOL, FILE_APPEND);
		http_response_code(200);
		echo json_encode(['status' => 'already processed']);
		exit();
	}

	// Ativa cliente
	$sqlUpdate = "UPDATE clientes SET status = 'ativo' WHERE id = ?";
	$stmtUpdate = $conexao->prepare($sqlUpdate);
	$stmtUpdate->bind_param("i", $clienteId);
	$stmtUpdate->execute();
	$stmtUpdate->close();

	// Marca transação como processada
	$sqlUpdateTx = "UPDATE transacoes SET status = 'processado' WHERE codigo_transacao = ?";
	$stmtUpdateTx = $conexao->prepare($sqlUpdateTx);
	$stmtUpdateTx->bind_param("s", $txId);
	$stmtUpdateTx->execute();
	$stmtUpdateTx->close();

	file_put_contents('webhook_log.txt', date('Y-m-d H:i:s') . " - Sucesso: " . $txId . PHP_EOL, FILE_APPEND);
} else {
	// Não encontrou a transação
	file_put_contents('webhook_log.txt', date('Y-m-d H:i:s') . " - Transação não encontrada: " . $txId . PHP_EOL, FILE_APPEND);
	http_response_code(404);
	echo json_encode(['status' => 'not found']);
	exit();
}

http_response_code(200);
echo json_encode(['status' => 'processed']);
