<?php
header("Content-Security-Policy: default-src 'self'");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");

session_start();
if (isset($_GET['v'])) {
	$_SESSION['vendedor_id'] = $_GET['v'];
}

$planoSelecionado = $_GET['plano'] ?? null;

$planos = [
	'300' => 'Plano Básico: R$300,00',
	'450' => 'Plano Premium: R$450,00',
	'2160' => 'Plano Premium Anual: R$2.160,00 (40% off)',
	'3240' => 'Plano Diamante Anual: R$3.240,00 (40% off)',
];

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Busca Brasil Pay</title>
	<link rel="icon" href="../assets/img/favicon.png" type="image/png">
	<meta property="og:title" content="Busca Info">
	<meta property="og:description" content="Site de buscas">
	<meta property="og:image" content="https://BuscaInfo.online/public/assets/img/favicon.jpg">
	<meta property="og:url" content="https://BuscaInfo.online">
	<meta property="og:type" content="website">
	<link rel="stylesheet" href="../assets/css/pagamentos.css?v=<?php echo md5_file('../assets/css/pagamentos.css'); ?>">
</head>

<body>

	<div id="registrationContainer" class="container" style="background-color: #000d1e;">
		<img src="../assets/img/busca_brasil_icone.png" alt="Logo do Cliente" class="logo">
		<h1>Cadastro de Usuário</h1>
		<form id="registrationForm">
			<div class="form-group">
				<label for="username">Usuário:</label>
				<input type="text" id="username" placeholder="Digite seu nome de usuário" required>
			</div>
			<div class="form-group">
				<label for="password">Senha:</label>
				<input type="password" id="password" placeholder="Digite sua senha" required>
			</div>
			<button type="submit" id="registerButton">Cadastrar</button>
			<div id="registrationMessage" class="message-area"></div>
			<div class="copy">
				<p>Busca Brasil Pay | Tecnologia de Pagamento</p>
			</div>
		</form>
	</div>

	<div id="paymentContainer" class="container" style="display: none;">
		<img src="../assets/img/busca_brasil_icone.png" alt="Logo do Cliente" class="logo">
		<h1>Pagamento</h1>
		<label>Plano selecionado:</label>
		<select id="dep_valor">
			<?php if (isset($planos[$planoSelecionado])): ?>
				<option value="<?= $planoSelecionado ?>"><?= $planos[$planoSelecionado] ?></option>
			<?php else: ?>
				<?php foreach ($planos as $valor => $nome): ?>
					<option value="<?= $valor ?>"><?= $nome ?></option>
				<?php endforeach; ?>
			<?php endif; ?>
		</select>

		<button id="depositButton">Assinar Plano</button>
		<div id="dep_result"></div>
		<div class="copy">
			<p>Busca Info | Tecnologia de Pagamento</p>
		</div>
		<p id="loggedInUser" style="margin-top: 15px; font-size: 0.9em;"></p>
	</div>

	<script>
		const vendedorId = <?= json_encode($_SESSION['vendedor_id'] ?? null); ?>;
	</script>
	<script src="../assets/js/pagamento.js?v=<?php echo md5_file('../assets/js/pagamento.js'); ?>"></script>

</body>

</html>
