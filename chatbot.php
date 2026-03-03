<?php
session_start();
$nombre = $_SESSION['usuario'] ?? "Usuario";
?>
<body>
<div id="chatbot">
  <div id="chatbot-header">
      <!-- Menú hamburguesa -->
      <div class="menu-container">
          <div class="menu-btn" id="menuBtn">☰</div>
          <div class="menu-dropdown" id="menuDropdown">
              <button onclick="window.location.href='agendar_cita/agendar_cita.php'">📅 Agendar Citas</button>
              <button onclick="window.location.href='carrito/carrito_cata.php'">🛒 Ver Productos</button>
              <button onclick="clearChat()">🆕 Nuevo Chat</button>
              <button onclick="window.location.href='pag_principal.php'">🏠 Inicio</button>
          </div>
      </div>

      <!-- Logo de MediBot a la derecha -->
      <div class="medibot-right">MediBot 🤖</div>
  </div>

  <div id="messages-container">
      <div id="messages">
          <div id="placeholder-msg">Hola 👋, selecciona un síntoma o escribe el tuyo...</div>
      </div>
  </div>

  <div id="quick-options"></div>

  <div id="chat-input">
      <input type="text" id="input" placeholder="Escribe tu síntoma...">
      <button id="sendBtn">➤</button>
      <span id="typing-indicator">MediBot está escribiendo...</span>
  </div>
</div>

<style>
* {
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 0;
}
html, body {
    height: 100%;
    width: 100%;
    background: #fff0f5; /* Fondo rosado claro */
    color: #333;
}

#chatbot {
    display: flex;
    flex-direction: column;
    height: 100vh;
    width: 100%;
}

/* --- HEADER --- */
#chatbot-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    background: linear-gradient(135deg, #40E0D0, #FF69B4);
    color: #fff;
    font-size: 24px;
    font-weight: 700;
    position: relative;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
}

.medibot-right {
    font-size: 26px;
    font-weight: 700;
}

/* --- MENÚ HAMBURGUESA --- */
.menu-container {
    position: relative;
    z-index: 9999; /* Garantiza que quede encima del chat */
}
.menu-btn {
    font-size: 24px;
    cursor: pointer;
    user-select: none;
    transition: transform 0.2s ease;
}
.menu-btn:hover { transform: scale(1.1) rotate(5deg); }

.menu-dropdown {
    display: none;
    position: absolute;
    top: 40px;
    left: 0;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    flex-direction: column;
    min-width: 180px;
    overflow: hidden;
    opacity: 0;
    transform: translateY(-10px);
    transition: opacity 0.25s ease, transform 0.25s ease;
    z-index: 10000;
}
.menu-dropdown.show {
    display: flex;
    opacity: 1;
    transform: translateY(0);
}
.menu-dropdown button {
    background: none;
    border: none;
    padding: 12px 16px;
    text-align: left;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s;
}
.menu-dropdown button:hover {
    background: #ffe4ec;
    transform: scale(1.03);
}

/* --- MENSAJES --- */
#messages-container {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    overflow-y: auto;
    background: #fff; /* Fondo blanco para evitar exceso de rosado */
}

#messages {
    width: 100%;
    max-width: 600px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    position: relative;
}

#placeholder-msg {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: rgba(0, 0, 0, 0.3);
    text-align: center;
    font-size: 18px;
}

.msg-user, .msg-bot {
    padding: 12px 18px;
    border-radius: 20px;
    max-width: 70%;
    word-wrap: break-word;
    font-size: 15px;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
    opacity: 0;
    transform: translateY(10px);
    transition: all 0.3s ease;
}

.msg-user {
    align-self: flex-end;
    background: #FF69B4; /* Rosa vibrante */
    color: #fff;
    border-radius: 20px 20px 0 20px;
}
.msg-bot {
    align-self: flex-start;
    background: #E0F9F7; /* Turquesa muy claro */
    color: #333;
    border-radius: 20px 20px 20px 0;
}

/* --- BOTONES RÁPIDOS --- */
#quick-options {
    display: flex;
    justify-content: center;
    gap: 12px;
    padding: 10px 20px;
    flex-wrap: wrap;
}
.quick-btn {
    background: rgba(64, 224, 208, 0.15); /* Turquesa suave */
    border: 1px solid #40E0D0;
    padding: 10px 16px;
    border-radius: 25px;
    color: #008B8B;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.3s;
}
.quick-btn:hover {
    background: rgba(64, 224, 208, 0.3);
    transform: translateY(-2px);
}

/* --- INPUT --- */
#chat-input {
    display: flex;
    padding: 14px 20px;
    background: rgba(255, 192, 203, 0.2); /* Rosado muy suave */
    border-top: 2px solid #40E0D0;
    gap: 8px;
    align-items: center;
}

#input {
    flex: 1;
    border: none;
    padding: 14px 16px;
    font-size: 16px;
    background: #fff;
    color: #333;
    border-radius: 25px;
    outline: none;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
}
#input::placeholder { color: rgba(0, 0, 0, 0.4); }

#sendBtn {
    background: linear-gradient(135deg, #FF69B4, #FF6FAE);
    color: #fff;
    border: none;
    padding: 14px 18px;
    border-radius: 25px;
    cursor: pointer;
    font-weight: bold;
    font-size: 16px;
    transition: all 0.3s;
}
#sendBtn:hover {
    background: linear-gradient(135deg, #FF6FAE, #40E0D0);
    transform: translateY(-2px);
}

#typing-indicator {
    font-size: 14px;
    color: rgba(0, 0, 0, 0.5);
    margin-left: 10px;
    display: none;
}
</style>

<script>
  document.addEventListener('DOMContentLoaded', function () {
  const menuBtn = document.getElementById('menuBtn');
  const menuDropdown = document.getElementById('menuDropdown');

  menuBtn.addEventListener('click', () => {
      if (menuDropdown.classList.contains("show")) {
          menuDropdown.classList.remove("show");
          setTimeout(() => menuDropdown.style.display = "none", 250);
      } else {
          menuDropdown.style.display = "flex";
          setTimeout(() => menuDropdown.classList.add("show"), 10);
      }
  });

  document.addEventListener('click', (e) => {
      if (!menuBtn.contains(e.target) && !menuDropdown.contains(e.target)) {
          menuDropdown.classList.remove("show");
          setTimeout(() => menuDropdown.style.display = "none", 250);
      }
  });
});
document.addEventListener('DOMContentLoaded', function () {
  const messages = document.getElementById('messages');
  const input = document.getElementById('input');
  const placeholder = document.getElementById('placeholder-msg');
  const quickOptions = document.getElementById('quick-options');
  const typingIndicator = document.getElementById('typing-indicator');
  const clearBtn = document.getElementById('clearBtn');
  const sendBtn = document.getElementById('sendBtn');
  let nombre="<?php echo $nombre?>";

  const sintomasComunes = ["Dolor de cabeza", "Dolor articular", "Gripa"];
  let primeraConsulta = true;
  let preguntandoCondicion = true;
  let condicionPaciente = null;

  // Scroll confiable
  function scrollInteligente() {
    requestAnimationFrame(() => {
      messages.scrollTop = messages.scrollHeight;
      setTimeout(()=> messages.scrollTop = messages.scrollHeight, 0);
    });
  }

  // Añade un mensaje al chat
  function addMessage(text, sender = "bot") {
    if (placeholder) placeholder.style.display = "none";
    typingIndicator.style.display = "none";

    const div = document.createElement('div');
    div.className = sender === "user" ? "msg-user" : "msg-bot";
    div.innerHTML = `<b>${sender === "user" ? "Tú" : "MediBot"}:</b> ${text}`;
    messages.appendChild(div);

    setTimeout(() => {
      div.style.opacity = "1";
      div.style.transform = "translateY(0)";
      scrollInteligente();
    }, 50);
  }

  // Muestra botones de condición (pantalla inicial)
  function renderConditionOptions() {
    quickOptions.innerHTML = "";
    addMessage("Hola 👋" + nombre + ", soy MediBot. Antes de continuar dime si tienes alguna condición médica:", "bot");
    ["Ninguna","Diabetes","Hipertensión","Embarazo"].forEach(c => {
      const btn = document.createElement('button');
      btn.className = "quick-btn";
      btn.textContent = c;
      btn.onclick = () => seleccionarCondicion(c);
      quickOptions.appendChild(btn);
    });
    // mostrar contenedor por si estaba oculto
    quickOptions.style.display = "flex";
  }

  // Muestra preguntas rápidas (síntomas) UNA vez después de seleccionar condición
  function renderQuickOptionsOnce() {
    if (!primeraConsulta) return;
    quickOptions.innerHTML = "";
    sintomasComunes.forEach(s => {
      const btn = document.createElement("button");
      btn.className = "quick-btn";
      btn.textContent = s;
      btn.onclick = () => enviar(s);
      quickOptions.appendChild(btn);
    });
    primeraConsulta = false;
    quickOptions.style.display = "flex";
  }

  function seleccionarCondicion(cond) {
    condicionPaciente = cond;
    preguntandoCondicion = false;
    addMessage("Tengo: " + cond, "user");
    // ocultar botones de condición de inmediato
    quickOptions.innerHTML = "";
    setTimeout(() => {
      addMessage("Perfecto ✅. Ahora dime tu síntoma.", "bot");
      // mostramos las sugerencias de síntoma SOLO UNA VEZ
      renderQuickOptionsOnce();
    }, 400);
  }

  // Enviar mensaje al backend
  async function enviar(sintoma = null) {
    if (preguntandoCondicion) {
      addMessage("⚠️ Primero selecciona tu condición médica.", "bot");
      return;
    }
    const texto = sintoma || input.value.trim();
    if (!texto) return;

    addMessage(texto, "user");
    input.value = "";
    typingIndicator.style.display = "inline";

    // ocultamos sugerencias después del primer envío para que no vuelvan a molestar
    quickOptions.innerHTML = "";

    try {
      const res = await fetch("http://127.0.0.1:5000/chat", {
        method: "POST",
        headers: {"Content-Type":"application/json"},
        body: JSON.stringify({
          sintoma: texto,
          condicion: condicionPaciente || "ninguna",
          usuario_id: "<?php echo $_SESSION['id'] ?? ''; ?>"
        })
      });
      const data = await res.json();
      addMessage(data.respuesta || "No hubo respuesta del bot.", "bot");
    } catch (err) {
      console.error("Error chat:", err);
      addMessage("⚠️ Error al conectar con el bot.", "bot");
    }
  }

  // LIMPIAR CHAT: elimina solo los mensajes (.msg-user y .msg-bot),
  // preserva placeholder y el contenedor messages.
  function clearChat() {
    // remover mensajes existentes
    const nodes = messages.querySelectorAll('.msg-user, .msg-bot');
    nodes.forEach(n => n.remove());

    // restaurar placeholder y estado inicial
    if (placeholder) placeholder.style.display = "block";
    typingIndicator.style.display = "none";
    primeraConsulta = true;
    preguntandoCondicion = true;
    condicionPaciente = null;

    // renderizamos la pantalla inicial de condiciones
    quickOptions.innerHTML = "";
    renderConditionOptions();
  }

  // Guardar listeners
  if (clearBtn) {
    clearBtn.addEventListener('click', (e) => {
      e.preventDefault();
      clearBtn.disabled = true;
      clearBtn.style.opacity = 0.7;
      setTimeout(() => { clearBtn.disabled = false; clearBtn.style.opacity = 1; }, 400);
      clearChat();
    });
  } else {
    console.warn("clearBtn no encontrado en DOM");
  }

  if (sendBtn) {
    sendBtn.addEventListener('click', (e) => { e.preventDefault(); enviar(); });
  }
  input.addEventListener('keypress', (e) => { if (e.key === "Enter") enviar(); });

  // Inicializamos
  renderConditionOptions();
});
</script>

