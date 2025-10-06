<?php
$data = json_decode(file_get_contents("php://input"), true);

// Dados dinâmicos recebidos
$valor = $data["valor"] ?? null;
$nome = $data["nome"] ?? "Cliente Teste";

// Valores permitidos (em centavos, ex: 200 = R$2,00)
$valoresPermitidos = [300, 450, 2160, 3240];
if (!in_array($valor, $valoresPermitidos)) {
	http_response_code(400);
	echo json_encode(['error' => 'Valor de depósito inválido.']);
	exit;
}

// Informações fixas de autenticação LunoxPay
$clientId = '2d9aca81-f8c4-4d7e-881f-96303d40e62f';
$clientSecret = '16d07cdb-88cf-44fe-bb27-ed8e978c6d7f';
$webhookUrl = 'https://buscabrasilpay.online/public/backend/webhook_pearpay.php';

// Criação do payload para gerar QR Code
$payload = [
	'amount' => strval($valor), // sempre string
	'clientId' => $clientId,
	'clientSecret' => $clientSecret,
	'externalId' => $nome,
	'webhookurl' => $webhookUrl
];

// Faz a requisição cURL para LunoxPay
$ch = curl_init("https://api.pearpay.com.br/requestQrCode");

curl_setopt_array($ch, [
	CURLOPT_RETURNTRANSFER => true,
	CURLOPT_POST => true,
	CURLOPT_HTTPHEADER => [
		'Content-Type: application/json'
	],
	CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
	http_response_code(500);
	echo json_encode(['error' => curl_error($ch)]);
} else {
	http_response_code(curl_getinfo($ch, CURLINFO_HTTP_CODE));
	echo $response;
}

curl_close($ch);
