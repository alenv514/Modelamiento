<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../login.php");
    exit();
}
$id_chat_inicial = isset($_GET['id_chat']) ? (int) $_GET['id_chat'] : 0;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Mis Chats - ShopMate</title>
    <link rel="stylesheet" href="../styles.css">
    <style>
        body {
            background-color: #f8fafc;
        }

        .chat-container {
            display: flex;
            height: calc(100vh - 80px);
            max-width: 1200px;
            margin: 20px auto;
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .chat-sidebar {
            width: 320px;
            border-right: 1px solid #e2e8f0;
            display: flex;
            flex-direction: column;
            background: #f8fafc;
        }

        .chat-header {
            padding: 20px;
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 700;
            color: #176d7a;
            font-size: 1.1em;
        }

        .chat-list {
            flex: 1;
            overflow-y: auto;
        }

        .chat-item {
            padding: 15px 20px;
            border-bottom: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chat-item:hover {
            background: #fff;
        }

        .chat-item.active {
            background: #e0f2f1;
            border-left: 4px solid #176d7a;
        }

        .chat-item-title {
            font-weight: 600;
            color: #334155;
            margin-bottom: 4px;
        }

        .chat-item-subtitle {
            font-size: 0.85em;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .chat-main {
            flex: 1;
            display: flex;
            flex-direction: column;
            background: #fff;
        }

        .messages-area {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
            background: #ffffff;
        }

        .message {
            max-width: 70%;
            padding: 10px 16px;
            border-radius: 12px;
            font-size: 0.95em;
            line-height: 1.5;
            position: relative;
            word-wrap: break-word;
        }

        .message.sent {
            align-self: flex-end;
            background: #176d7a;
            color: #fff;
            border-bottom-right-radius: 2px;
        }

        .message.received {
            align-self: flex-start;
            background: #f1f5f9;
            color: #334155;
            border-bottom-left-radius: 2px;
        }

        .message img {
            max-width: 100%;
            border-radius: 8px;
            margin-top: 5px;
            cursor: pointer;
        }

        .message-time {
            font-size: 0.7em;
            margin-top: 4px;
            opacity: 0.8;
            text-align: right;
        }

        .input-area {
            padding: 20px;
            background: #fff;
            border-top: 1px solid #e2e8f0;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .input-area input[type="text"] {
            flex: 1;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            transition: border-color 0.2s;
        }

        .input-area input[type="text"]:focus {
            border-color: #176d7a;
        }

        .attach-btn {
            background: #e2e8f0;
            color: #475569;
            border: none;
            width: 42px;
            height: 42px;
            border-radius: 8px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2em;
            transition: background 0.2s;
        }

        .attach-btn:hover {
            background: #cbd5e1;
        }

        .send-btn {
            padding: 0 24px;
            height: 42px;
            background: #176d7a;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }

        .send-btn:hover {
            background: #135a65;
        }

        .empty-state {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #94a3b8;
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            margin-bottom: 16px;
            opacity: 0.5;
        }
    </style>
</head>

<body>
    <?php include '../PAG_INICIO/navbar.php'; echo renderNavbar(); ?>

    <div class="chat-container">
        <div class="chat-sidebar">
            <div class="chat-header">Mis Conversaciones</div>
            <div class="chat-list" id="chatList">
                <!-- Lista de chats cargada vía JS -->
            </div>
        </div>
        <div class="chat-main">
            <div id="chatHeader" class="chat-header" style="display:none; border-bottom: 1px solid #f0f0f0;">
                <span id="chatTitle">Chat</span>
            </div>
            <div id="messagesArea" class="messages-area">
                <div class="empty-state">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z">
                        </path>
                    </svg>
                    <p>Selecciona una conversación para comenzar</p>
                </div>
            </div>
            <div id="inputArea" class="input-area" style="display:none;">
                <input type="file" id="imageInput" accept="image/*" style="display:none;">
                <button class="attach-btn" onclick="document.getElementById('imageInput').click()" title="Adjuntar imagen">&#128247;</button>
                <input type="text" id="messageInput" placeholder="Escribe un mensaje..." autocomplete="off">
                <button id="sendBtn" class="send-btn">Enviar</button>
            </div>
        </div>
    </div>

    <script>
        let currentChatId = <?php echo $id_chat_inicial; ?>;
        let pollingInterval;

        document.addEventListener('DOMContentLoaded', () => {
            loadChats();
            if (currentChatId > 0) {
                loadMessages(currentChatId);
            }

            document.getElementById('sendBtn').addEventListener('click', sendMessage);
            document.getElementById('messageInput').addEventListener('keypress', (e) => {
                if (e.key === 'Enter') sendMessage();
            });
            
            // Auto-enviar imagen al seleccionar
            document.getElementById('imageInput').addEventListener('change', function() {
                if(this.files && this.files[0]) {
                    sendMessage();
                }
            });
        });

        async function loadChats() {
            try {
                const res = await fetch('chat_api.php?action=listar_chats');
                const data = await res.json();
                if (data.success) {
                    const list = document.getElementById('chatList');
                    list.innerHTML = '';
                    data.chats.forEach(chat => {
                        const item = document.createElement('div');
                        item.className = `chat-item ${chat.ID_CHAT == currentChatId ? 'active' : ''}`;
                        item.onclick = (e) => {
                            if(!e.target.closest('.delete-chat-btn')) {
                                selectChat(chat.ID_CHAT, chat.NOM_PRO, chat.otro_usuario);
                            }
                        };
                        item.innerHTML = `
                        <div style="flex:1;">
                            <div class="chat-item-title">${chat.otro_usuario}</div>
                            <div class="chat-item-subtitle">
                                <span style="font-weight:600;color:#176d7a;">${chat.NOM_PRO}</span> • 
                                ${chat.ultimo_mensaje || '<i>Sin mensajes</i>'}
                            </div>
                        </div>
                        <button class="delete-chat-btn" onclick="deleteChat(${chat.ID_CHAT})" title="Eliminar conversación" style="background:none;border:none;color:#ef4444;cursor:pointer;padding:4px;">
                            &#128465;
                        </button>
                    `;
                        list.appendChild(item);
                    });
                }
            } catch (e) {
                console.error('Error cargando chats', e);
            }
        }

        async function deleteChat(id) {
            if(!confirm('¿Estás seguro de eliminar este chat? Desaparecerá de tu lista.')) return;
            
            try {
                const form = new FormData();
                form.append('id_chat', id);
                
                const res = await fetch('chat_api.php?action=eliminar_chat', {
                    method: 'POST',
                    body: form
                });
                const data = await res.json();
                
                if(data.success) {
                    if(currentChatId == id) {
                        currentChatId = 0;
                        document.getElementById('chatHeader').style.display = 'none';
                        document.getElementById('inputArea').style.display = 'none';
                        document.getElementById('messagesArea').innerHTML = `
                            <div class="empty-state">
                                <p>Chat eliminado</p>
                            </div>`;
                    }
                    loadChats();
                } else {
                    alert('Error al eliminar: ' + (data.error || 'Desconocido'));
                }
            } catch(e) {
                console.error(e);
                alert('Error de conexión');
            }
        }

        function selectChat(id, product, user) {
            currentChatId = id;
            document.getElementById('chatTitle').textContent = `${user} - ${product}`;
            document.getElementById('chatHeader').style.display = 'block';
            document.getElementById('inputArea').style.display = 'flex';

            // Actualizar clase active
            document.querySelectorAll('.chat-item').forEach(el => el.classList.remove('active'));
            // Recargar lista para actualizar active (o hacerlo manual)
            loadChats();

            loadMessages(id);
        }

        async function loadMessages(id) {
            if (pollingInterval) clearInterval(pollingInterval);

            await fetchMessages(id);
            pollingInterval = setInterval(() => fetchMessages(id), 3000);
        }

        async function fetchMessages(id) {
            try {
                const res = await fetch(`chat_api.php?action=obtener_mensajes&id_chat=${id}`);
                const data = await res.json();
                if (data.success) {
                    const area = document.getElementById('messagesArea');
                    // Simple render: limpiar y pintar todo (idealmente solo agregar nuevos)
                    // Para evitar parpadeo, podríamos comparar. Por simplicidad, repintamos.
                    area.innerHTML = '';

                    if (data.mensajes.length === 0) {
                        area.innerHTML = '<div style="text-align:center;color:#aaa;margin-top:20px;">No hay mensajes aún.</div>';
                    } else {
                        data.mensajes.forEach(msg => {
                            const div = document.createElement('div');
                            div.className = `message ${msg.es_mio ? 'sent' : 'received'}`;
                            
                            let content = msg.mensaje;
                            if (msg.tipo === 'imagen' && msg.url) {
                                content = `<img src="${msg.url}" alt="Imagen adjunta" onclick="window.open(this.src)">`;
                                if(msg.mensaje && msg.mensaje !== 'Imagen adjunta') {
                                    content += `<div style="margin-top:5px;">${msg.mensaje}</div>`;
                                }
                            }

                            div.innerHTML = `
                            ${content}
                            <div class="message-time">${msg.fecha}</div>
                        `;
                            area.appendChild(div);
                        });
                    }
                    // Scroll al final
                    area.scrollTop = area.scrollHeight;
                }
            } catch (e) {
                console.error('Error cargando mensajes', e);
            }
        }

        async function sendMessage() {
            const textInput = document.getElementById('messageInput');
            const fileInput = document.getElementById('imageInput');
            const text = textInput.value.trim();
            const file = fileInput.files[0];

            if ((!text && !file) || currentChatId <= 0) return;

            try {
                const form = new FormData();
                form.append('id_chat', currentChatId);
                form.append('mensaje', text);
                if (file) {
                    form.append('imagen', file);
                }

                // UI Feedback inmediato (opcional)
                const sendBtn = document.getElementById('sendBtn');
                const originalText = sendBtn.innerText;
                sendBtn.innerText = '...';
                sendBtn.disabled = true;

                const res = await fetch('chat_api.php?action=enviar_mensaje', {
                    method: 'POST',
                    body: form
                });
                const data = await res.json();
                
                sendBtn.innerText = originalText;
                sendBtn.disabled = false;

                if (data.success) {
                    textInput.value = '';
                    fileInput.value = ''; // Limpiar input file
                    fetchMessages(currentChatId);
                } else {
                    alert('Error enviando mensaje: ' + (data.error || 'Desconocido'));
                }
            } catch (e) {
                console.error(e);
                alert('Error de conexión');
            }
        }
    </script>
</body>

</html>