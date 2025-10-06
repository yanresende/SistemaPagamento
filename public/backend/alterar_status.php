<?php
header('Content-Type: application/json');
ob_start();

require 'config.php';

try {
	$data = json_decode(file_get_contents("php://input"), true);

	if (json_last_error() !== JSON_ERROR_NONE) {
		throw new InvalidArgumentException("Erro ao decodificar JSON.");
	}

	if (!isset($data["username"]) || !isset($data["amount"])) {
		throw new InvalidArgumentException("Campos 'username' e 'valor' são obrigatórios.");
	}

	$username = trim($data["username"]);
	$amount = $data["amount"] ?? null;
	$codigoTransacao = trim($data["transacaoId"]);

	if (empty($codigoTransacao)) {
		echo json_encode(["success" => false, "message" => "ID da transação não informado."]);
		exit();
	}

	if (strlen($username) > 50 || strlen($codigoTransacao) > 100) {
		echo json_encode(["success" => false, "message" => "Dados excedem o tamanho permitido."]);
		exit();
	}

	// ✅ Validação do valor permitido
	$valoresPermitidos = [300, 450, 2160, 3240];
	if (!in_array($amount, $valoresPermitidos)) {
		echo json_encode(["success" => false, "message" => "Valor de plano inválido."]);
		exit();
	}

	// Define o plano e validade
	$dias_validade = 30; // padrão mensal
	switch ($amount) {
		case 300:
			$plano = "Pro";
			$id_plano = 1;
			break;
		case 450:
			$plano = "Elite";
			$id_plano = 2;
			break;
		case 2160:
			$plano = "Pro_Anual";
			$id_plano = 3;
			$dias_validade = 365;
			break;
		case 3240:
			$plano = "Elite_Anual";
			$id_plano = 4;
			$dias_validade = 365;
			break;
	}

	if (empty($username)) {
		echo json_encode(["success" => false, "message" => "Preencha todos os campos!"]);
		exit();
	}

	$sqlCheck = "SELECT id FROM clientes WHERE usuario = ?";
	$stmtCheck = $conexao->prepare($sqlCheck);
	$stmtCheck->bind_param("s", $username);
	$stmtCheck->execute();
	$resultCheck = $stmtCheck->get_result();

	if ($resultCheck->num_rows === 0) {
		$stmtCheck->close();
		echo json_encode(["success" => false, "message" => "Usuário não encontrado."]);
		exit();
	}
	$cliente = $resultCheck->fetch_assoc();
	$cliente_id = $cliente['id'];
	$stmtCheck->close();

	// Calcula data de expiração se aplicável
	$data_expira = null;
	if ($dias_validade !== null) {
		$data_expira = (new DateTime())->modify("+$dias_validade days")->format("Y-m-d");
	}

	// Atualiza dados
	$sqlUpdate = "UPDATE clientes SET plano = ?, data_last_pg = CURDATE(), data_expira = ?, plano_id = ? WHERE usuario = ?";
	$stmtUpdate = $conexao->prepare($sqlUpdate);

	if ($stmtUpdate === false) {
		throw new RuntimeException("Erro ao preparar a atualização: " . $conexao->error);
	}

	$stmtUpdate->bind_param("ssss", $plano, $data_expira, $id_plano, $username);

	$updateSuccess = false;
	if ($stmtUpdate->execute()) {
		$updateSuccess = true;
	}
	$stmtUpdate->close();

	$sqlVerificaTransacao = "SELECT id FROM transacoes WHERE codigo_transacao = ?";
	$stmtVerifica = $conexao->prepare($sqlVerificaTransacao);
	$stmtVerifica->bind_param("s", $codigoTransacao);
	$stmtVerifica->execute();
	$resultVerifica = $stmtVerifica->get_result();

	if ($resultVerifica->num_rows > 0) {
		echo json_encode(["success" => false, "message" => "Transação já processada."]);
		exit();
	}
	$stmtVerifica->close();

	// Insere transação
	$tipoTransacao = 'plano';
	$sqlTransacao = "INSERT INTO transacoes (codigo_transacao, cliente_id, tipo, valor) VALUES (?, ?, ?, ?)";
	$stmtTransacao = $conexao->prepare($sqlTransacao);
	$stmtTransacao->bind_param("siss", $codigoTransacao, $cliente_id, $tipoTransacao, $amount);
	$stmtTransacao->execute();
	$stmtTransacao->close();

	if ($updateSuccess) {
		echo json_encode(["success" => true, "message" => "Transação registrados com sucesso."]);
	} else {
		echo json_encode(["success" => false, "message" => "Erro ao atualizar status."]);
	}
} catch (mysqli_sql_exception $e) {
	ob_end_clean();
	error_log("Erro MySQL (alterar_status.php): " . $e->getMessage());
	echo json_encode(["success" => false, "message" => "Erro interno no servidor [DB]."]);
} catch (InvalidArgumentException $e) {
	ob_end_clean();
	echo json_encode(["success" => false, "message" => $e->getMessage()]);
} catch (Exception $e) {
	ob_end_clean();
	error_log("Erro Geral (alterar_status.php): " . $e->getMessage());
	echo json_encode(["success" => false, "message" => "Erro interno no servidor."]);
} finally {
	ob_end_flush();
}
