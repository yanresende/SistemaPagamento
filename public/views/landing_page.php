<?php
session_start();

if (isset($_GET['v'])) {
	$_SESSION['vendedor_id'] = $_GET['v'];
}

$vendedorId = $_SESSION['vendedor_id'] ?? null;
$loginUrl = "https://buscabrasil.online/public/views/login.php";
if ($vendedorId) {
	$loginUrl .= "?v=" . urlencode($vendedorId);
}

?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Busca Brasil</title>
	<link rel="icon" href="../assets/img/favicon.jpg" type="image/png">
	<meta property="og:title" content="Busca Info">
	<meta property="og:description" content="Site de buscas">
	<meta property="og:image" content="https://BuscaInfo.online/public/assets/img/favicon.jpg">
	<meta property="og:url" content="https://BuscaInfo.online">
	<meta property="og:type" content="website">
	<link rel="stylesheet" href="../assets/css/main.css?v=<?php echo md5_file('../assets/css/main.css'); ?>">
</head>

<body>
	<header class="header">
		<div class="header__container">
			<h1>
				<img class="header__logo" src="../assets/img/busca_brasil_icone.png" alt="Busca Info Logo">
			</h1>
			<ul class="header__links">
				<li class="header__links__item">
					<a href="#plans" class="button button--secondary">Assine agora</a>
				</li>
				<li class="header__links__item">
					<a href="<?php echo $loginUrl; ?>" class="button button--dark">Entrar</a>
				</li>
			</ul>
		</div>
	</header>
	<section class="hero">
		<div class="hero__content">
			<div class="hero__content_branding">
				<img src="../assets/img/busca_brasil_icone.png" alt="Busca Info logo" class="hero__content__logo">
			</div>
			<h3 class="title--small">
				Todas as consultas em um só lugar
			</h3>
			<p>
				<a href="#plans" class="link-text">Assinar no Busca Brasil</a>
				<br>
				<span class="text">
					Planos a partir de R$ 300,00/mês*
				</span>
			</p>
			<ul class="hero__content__combos">
				<li class="hero__content__combos__combo">
					<img src="../assets/img/busca_brasil_icone.png" alt="Busca Info - Star+ - Combo+">
					<a id="cta-whatsapp" class="button whats cta-whatsapp" href="#" target="_blank">Whatsapp</a>
					<span class="text">Faça um teste agora</span>
				</li>
			</ul>
			<p class="text--small">
				*Preços promocionais de lançamento.
			</p>
		</div>
	</section>

	</section>
	<section id="plans" class="plans">
		<h2 class="title--big">Planos Mensais</h2>
		<ul class="plans__list">
			<li class="plans__list__item">
				<img src="../assets/img/busca_brasil_icone.png" alt="Busca Info">
				<strong class="title--small">R$ 300,00/mês*</strong>
				<p class="text--big">
					No pacote Pro, você tem acesso a 300 consultas diariamente.
				</p>
				<button data-plan="300" class="button plan-button">Assine agora</button>
			</li>
			<li class="plans__list__item">
				<img src="../assets/img/busca_brasil_icone.png" alt="Busca Info">
				<strong class="title--small">R$ 450,00/mês*</strong>
				<p class="text--big">
					No pacote Premium, você tem acesso a consultas ilimitadas por módulo diariamente.
				</p>
				<button data-plan="450" class="button plan-button">Assine agora</button>
			</li>
		</ul>
		<p class="text--small">
			*Preços promocionais de lançamento.
		</p>
	</section>
	<section class="plans">
		<h2 class="title--big">Planos Anuais</h2>
		<ul class="plans__list">
			<li class="plans__list__item">
				<img src="../assets/img/busca_brasil_icone.png" alt="Busca Info">
				<strong class="title--small">R$ 2.160,00/ano*</strong>
				<p class="text--big">
					No pacote Premium Anual, você tem acesso a 300 consultas por módulo diariamente.
				</p>
				<button data-plan="2160" class="button plan-button">Assine agora</button>
			</li>
			<li class="plans__list__item">
				<img src="../assets/img/busca_brasil_icone.png" alt="Busca Info">
				<strong class="title--small">R$ 3.240,00/ano*</strong>
				<p class="text--big">
					No pacote Diamante Anual, você tem acesso a consultas ilimitadas por módulo diariamente.
				</p>
				<button data-plan="3240" class="button plan-button">Assine agora</button>
			</li>

		</ul>
		<p class="text--small">
			*Preços promocionais de lançamento.
		</p>
	</section>
	<section class="faq">
		<h2 class="title--big">Perguntas frequentes</h2>
		<ul class="faq__questions">
			<li class="faq__questions__item">
				<div class="faq__questions__item__question" data-faq-question>
					Qual o melhor plano para mim?
				</div>
				<div class="faq__questions__item__answer text--big">
					Segue as sugestões:
					<p>• Sugerimos o Plano Pro, pois te dará 300 consultas diarias, mas caso veja que tem mais demanda, o Elite é a escolha certa</p>
				</div>
			</li>
			<li class="faq__questions__item">
				<div class="faq__questions__item__question" data-faq-question="">
					Como funciona a plataforma?
				</div>
				<div class="faq__questions__item__answer text--big">
					<p>Pontos importantes:</p>
					<p>• Você poderá consultar cada modulo equivalentemente ao plano que escolheu por dia, todo dia é resetado o contador.</p>
					<p>• Muitos modulos tem varias opções de buscadores, para ter mais opções de informações de nossos bancos de dados.</p>
				</div>
			</li>
			<li class="faq__questions__item">
				<div class="faq__questions__item__question" data-faq-question="">
					Quais formas de pagamento posso utilizar?
				</div>
				<div class="faq__questions__item__answer text--big">
					Você pode utilizar: No momento estamos apenas com o Pix sendo nosso método de pagamento principal, mas futuramente aceitaremos cartões.
				</div>
			</li>
			<li class="faq__questions__item">
				<div class="faq__questions__item__question" data-faq-question="">
					Tenho acesso ao suporte tecnico?
				</div>
				<div class="faq__questions__item__answer text--big">
					Claro! Basta acionar o seu vendedor via Whatsapp ou pela aba do seu perfil dentro do site que você será direcionado para seu vendedor,
					ele irá te ajudar com qualquer dúvida que você tiver.
				</div>
			</li>
		</ul>
	</section>
	<footer class="footer">
		<div class="footer__container">
			<img class="footer__logo" src="../assets/img/busca_brasil_icone.png" alt="Busca Brasil">
			<ul class="footer__links">
				<li class="footer__links__item">
					<div class="language-selector">
						<img src="../assets/img/busca_brasil_icone.png" alt="Glogo do mundo">
						<select>
							<option>English</option>
							<option selected>Português</option>
						</select>
					</div>
				</li>
				<li class="footer__links__item">
					<a class="text--small" href="#">Termos e Condições de Uso</a>
				</li>
				<li class="footer__links__item">
					<a class="text--small" href="#">Política e privacidade</a>
				</li>
				<li class="footer__links__item">
					<a class="text--small" href="#">Proteção de Dados no Brasil</a>
				</li>
				<li class="footer__links__item">
					<a class="text--small" href="#">Anúncios personalizados</a>
				</li>
				<li class="footer__links__item">
					<a class="text--small" href="#">Dispositivos compatíveis</a>
				</li>
				<li class="footer__links__item">
					<a class="text--small" href="#">Ajuda</a>
				</li>
				<li class="footer__links__item">
					<a class="text--small" href="#">Sobre o Busca Info</a>
				</li>
			</ul>
			<p class="text--small">
				® 2025 Busca Info. Todos os direitos reservados. Serviço de assinatura
				paga.
				Conteúdo sujeito a disponibilidade.
			</p>
			<p class="text--small">
				Busca Info é um serviço pago, baseado em assinatura e sujeito a termos e condições.
			</p>
		</div>
	</footer>

	<!-- Modal -->
	<div id="meuModal" class="modal">
		<div class="modal-conteudo">
			<span class="fechar">&times;</span>
			<iframe id="iframeModal" src="" frameborder="0"></iframe>
		</div>
	</div>

	<script src="../assets/js/main.js"></script>
	<script>
		// Abre o modal com a página desejada
		function abrirModal(url) {
			const modal = document.getElementById("meuModal");
			const iframe = document.getElementById("iframeModal");
			iframe.src = url;
			modal.style.display = "block";
		}

		// Fecha o modal
		document.querySelector(".fechar").onclick = function() {
			document.getElementById("meuModal").style.display = "none";
			document.getElementById("iframeModal").src = ""; // Limpa o iframe
		};

		// Fecha clicando fora do modal
		window.onclick = function(event) {
			const modal = document.getElementById("meuModal");
			if (event.target == modal) {
				modal.style.display = "none";
				document.getElementById("iframeModal").src = "";
			}
		};

		const planButtons = document.querySelectorAll('.plan-button');
		planButtons.forEach(button => {
			button.addEventListener('click', (e) => {
				e.preventDefault();
				const plano = button.getAttribute('data-plan');
				const vendedorId = <?= json_encode($_SESSION['vendedor_id'] ?? null); ?>;
				let url = `termo_adesao.php?plano=${plano}`;
				if (vendedorId) url += `&v=${vendedorId}`;
				window.location.href = url;
			});
		});
	</script>
</body>

</html>
