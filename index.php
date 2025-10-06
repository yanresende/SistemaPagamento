<?php
session_start();

if (isset($_GET['v'])) {
	$_SESSION['vendedor_id'] = $_GET['v'];
}

header("Location: public/views/landing_page.php");
exit;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Verificando Acesso</title>
	<link rel="icon" href="public/assets/img/favicon.png" type="image/png">
	<meta property="og:title" content="Busca Info">
	<meta property="og:description" content="Site de buscas">
	<meta property="og:image" content="https://BuscaInfo.online/public/assets/img/favicon.jpg">
	<meta property="og:url" content="https://BuscaInfo.online">
	<meta property="og:type" content="website">
</head>

<body>

</body>

</html>
