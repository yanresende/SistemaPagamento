// --- Elementos do DOM ---
// Elementos do Cadastro (NOVOS)
const registrationContainer = document.getElementById("registrationContainer");
const registrationForm = document.getElementById("registrationForm");
const usernameInput = document.getElementById("username");
const passwordInput = document.getElementById("password");
const registerButton = document.getElementById("registerButton");
const registrationMessage = document.getElementById("registrationMessage");

// Elementos do Pagamento (Existentes + ID adicionado)
const paymentContainer = document.getElementById("paymentContainer");
const selectValor = document.getElementById("dep_valor");
const depositButton = document.getElementById("depositButton");
const resultDiv = document.getElementById("dep_result");
const loggedInUserP = document.getElementById("loggedInUser");

// --- Variáveis Globais ---
let currentUser = usernameInput;

// -----------------------------------------------------------------------------

// --- Funções ---

// Função para lidar com o cadastro
async function handleRegistration(event) {
	event.preventDefault();

	const username = usernameInput.value.trim();
	const password = passwordInput.value.trim();

	// Limpa mensagens anteriores e remove classes
	registrationMessage.textContent = "";
	registrationMessage.className = "message-area";

	// Validação básica no cliente
	if (!username || !password) {
		registrationMessage.textContent =
			"Por favor, preencha o usuário e a senha.";
		registrationMessage.classList.add("error");
		return;
	}

	// Desabilita botão e mostra feedback
	registerButton.disabled = true;
	registerButton.textContent = "Cadastrando...";

	const dataToSend = {
		username: username,
		password: password,
		vendedor_id: vendedorId, // ID do vendedor da URL
	};

	try {
		const response = await fetch("../backend/cadastro.php", {
			method: "POST",
			headers: {
				"Content-Type": "application/json",
				Accept: "application/json",
			},
			body: JSON.stringify(dataToSend),
		});

		const result = await response.json();

		if (response.ok && result.success) {
			// Sucesso no Cadastro
			registrationMessage.textContent = result.message;
			registrationMessage.classList.add("success");
			currentUser = username; // Armazena o usuário atual

			// Esconde cadastro, mostra pagamento após um pequeno delay
			setTimeout(() => {
				registrationContainer.style.display = "none";
				paymentContainer.style.display = "flex"; // Usa 'flex' pois .container tem display: flex
				if (loggedInUserP) {
					loggedInUserP.textContent = `Usuário: ${currentUser}`; // Mostra usuário logado
				}
			}, 1500);
		} else {
			// Falha no Cadastro (PHP retornou success: false ou erro HTTP)
			registrationMessage.textContent =
				result.message || "Erro desconhecido ao cadastrar.";
			registrationMessage.classList.add("error");
			// Reabilita o botão imediatamente em caso de erro
			registerButton.disabled = false;
			registerButton.textContent = "Cadastrar";
		}
	} catch (error) {
		// Erro na comunicação (rede, JSON inválido do PHP, etc.)
		console.error("Erro ao fazer fetch para cadastro.php:", error);
		registrationMessage.textContent =
			"Erro de comunicação com o servidor. Tente novamente.";
		registrationMessage.classList.add("error");
		// Reabilita o botão imediatamente em caso de erro
		registerButton.disabled = false;
		registerButton.textContent = "Cadastrar";
	}
	// Nota: O botão só é reabilitado em caso de erro. Se sucesso, o formulário some.
}

// Função existente para depositar (sem alterações na lógica principal)
async function depositar() {
	try {
		depositButton.disabled = true;
		const amount = parseFloat(selectValor.value);
		const username = usernameInput.value.trim();

		if (isNaN(amount) || amount <= 0) {
			alert("Selecione um valor de depósito válido.");
			return;
		}

		const response = await fetch("../backend/criar_transacao.php", {
			method: "POST",
			headers: { "Content-Type": "application/json" },
			body: JSON.stringify({ nome: username, valor: amount }),
		});

		const result = await response.json();

		if (response.ok && result.pixCopiaECola) {
			exibirResultadoLunox(result);
			statusForm(result.txid || result.id);
		} else {
			throw new Error("Erro na resposta ou QR Code ausente.");
		}
	} catch (error) {
		console.error("Erro na função depositar:", error);
		alert("Erro ao criar transação. Tente novamente.");
	} finally {
		depositButton.disabled = false;
	}
}

// Função existente para exibir resultado

function exibirResultadoLunox(result) {
	const qrCode = result.pixCopiaECola;
	const valor = result.amount;
	const status = result.status || "Aguardando pagamento";
	const transacaoId = result.txid || result.id || "-";

	let output = `<div class="resultado-container" style="text-align: center;">
    <div><strong>ID:</strong> ${transacaoId}</div>
    <div><strong>Valor:</strong> R$ ${valor}</div>
    <div id="statusPagamento"><strong>Status:</strong> ${status}</div>
    <div class='qr-container' style="margin-top: 20px;">
      <p><strong>Escaneie ou copie o código PIX:</strong></p>
      <img src='https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(
				qrCode
			)}' alt='QR Code PIX'>
      <br>
      <input type='text' id='qr_code_text' value='${qrCode}' readonly style="width: 90%; max-width: 400px; text-align: center; margin-top: 10px;">
      <br>
      <button id='copyButton' style="margin-top: 10px;">Copiar</button>
      <span id='copyFeedback' style='margin-left: 10px; color: green; display: none;'>Copiado!</span>
    </div>
  </div>`;

	resultDiv.innerHTML = output;

	const copyButton = document.getElementById("copyButton");
	if (copyButton) {
		copyButton.removeEventListener("click", copiarCodigo);
		copyButton.addEventListener("click", copiarCodigo);
	}
}

// Alterar Status do Usuário
async function statusForm(transacaoId) {
	const username = currentUser;
	const amount = selectValor.value;

	try {
		const response = await fetch("../backend/alterar_status.php", {
			method: "POST",
			headers: { "Content-Type": "application/json" },
			body: JSON.stringify({ username, amount, transacaoId }),
		});

		const result = await response.json();
		console.log("Resposta do statusForm:", result);
	} catch (error) {
		console.error("Erro no statusForm:", error);
	}
}

// --- Inicialização e Event Listeners ---

// Adiciona listener para o formulário de CADASTRO
if (registrationForm) {
	registrationForm.addEventListener("submit", handleRegistration);
} else {
	console.error("Formulário de cadastro não encontrado no DOM.");
}

// Adiciona listener para o botão de DEPÓSITO
if (depositButton) {
	depositButton.addEventListener("click", depositar);
} else {
	console.error("Botão de depósito não encontrado no DOM.");
}

// Função existente para copiar código (adaptada levemente para feedback)
function copiarCodigo() {
	const qrText = document.getElementById("qr_code_text");
	const copyFeedback = document.getElementById("copyFeedback");

	if (!qrText) return;

	qrText.select();
	qrText.setSelectionRange(0, 99999);

	try {
		navigator.clipboard
			.writeText(qrText.value)
			.then(() => {
				if (copyFeedback) {
					copyFeedback.style.display = "inline";
					setTimeout(() => {
						copyFeedback.style.display = "none";
					}, 2000);
				}
			})
			.catch((err) => {
				console.warn(
					"Falha ao usar Clipboard API, tentando método legado:",
					err
				);
				legacyCopy(qrText, copyFeedback); // Chama fallback
			});
	} catch (e) {
		console.warn("Clipboard API não disponível, tentando método legado.");
		legacyCopy(qrText, copyFeedback); // Chama fallback
	}
}

// Função legado para copiar (sem alterações)
function legacyCopy(inputElement, feedbackElement) {
	try {
		const successful = document.execCommand("copy");
		if (successful) {
			if (feedbackElement) {
				feedbackElement.style.display = "inline";
				setTimeout(() => {
					feedbackElement.style.display = "none";
				}, 2000);
			}
		} else {
			throw new Error('document.execCommand("copy") falhou.');
		}
	} catch (err) {
		console.error("Erro ao copiar código PIX (método legado):", err);
		alert("Erro ao copiar o código. Por favor, copie manualmente.");
	}
}
