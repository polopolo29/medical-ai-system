document.addEventListener('DOMContentLoaded', () => {
    const chatContainer = document.getElementById('ame-chat-container');
    if (!chatContainer) return;

    // --- 1. Creación de la Interfaz del Chat (HTML) ---
    chatContainer.innerHTML = `
        <div id="ame-chat-launcher">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.76c0 1.6 1.123 2.994 2.707 3.227 1.068.158 2.148.279 3.238.364.466.037.893.281 1.153.671L12 21l3.662-3.968c.26-.28.687-.635 1.153-.67 1.09-.086 2.17-.206 3.238-.365 1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.344 48.344 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" />
            </svg>
        </div>
        <div id="ame-chat-window" class="hidden">
            <div id="ame-chat-header">
                <span>Asistente Avatar MExchange</span>
                <span id="ame-chat-close">&times;</span>
            </div>
            <div id="ame-chat-messages"></div>
            <div id="ame-chat-options"></div>
        </div>
    `;

    // --- 2. Referencias a los Elementos del DOM ---
    const launcher = document.getElementById('ame-chat-launcher');
    const windowEl = document.getElementById('ame-chat-window');
    const closeButton = document.getElementById('ame-chat-close');
    const messagesEl = document.getElementById('ame-chat-messages');
    const optionsEl = document.getElementById('ame-chat-options');

    // --- 3. Definición de Flujos Conversacionales ---
    const chatFlows = {
        'start': {
            message: `¡Hola! 🌟 Soy el asistente de Avatar MExchange. Estoy aquí para guiarte hacia tu bienestar integral con información clara sobre nuestros productos y servicios.\n\n¿En qué puedo ayudarte hoy? Elige una opción:`,
            options: [
                { text: '1️⃣ Terapia Online Personalizada', next: 'terapia' },
                { text: '2️⃣ Curso: Medicina de Quinta Dimensión', next: 'curso' },
                { text: '3️⃣ Productos Naturistas y Suplementos', next: 'productos' },
                { text: '4️⃣ Cómo Comprar y Métodos de Pago', next: 'pagos' },
                { text: '5️⃣ Otras preguntas', next: 'otras' }
            ]
        },
        'terapia': {
            message: `Ofrecer terapia personalizada es un honor para nosotros. 💫\n\n¿Qué incluye?\n• Sesiones online completamente personalizadas\n• Duración flexible según tus necesidades (generalmente 1 hora)\n• Enfoque espiritual-científico integral\n• Agenda preferentemente el mismo día\n\nProceso sencillo:\n1. Adquieres la terapia en nuestra tienda\n2. Nuestro equipo te contacta por WhatsApp en menos de 4 horas\n3. Agendamos tu consulta según tu disponibilidad\n\nEste es tu primer paso hacia la transformación personalizada que tu ser necesita.`,
            video: 'https://www.instagram.com/p/C9fNSX8s6Rp/',
            link: 'https://avatarmexchange.com/product/terapia-online/?currency=mxn',
            question: '¿Te gustaría que te guíe paso a paso para completar tu compra ahora? 🙏',
            options: [
                { text: 'Sí, por favor guíame', action: 'redirect', url: 'https://avatarmexchange.com/product/terapia-online/?currency=mxn' },
                { text: 'Tengo preguntas específicas', next: 'otras' },
                { text: 'Volver al menú principal', next: 'start' }
            ]
        },
        'curso': {
            message: `El curso "Medicina de Quinta Dimensión" es un viaje transformador hacia tu máximo potencial. 🌌\n\nAprenderás a:\n• Identificar venenos ocultos en alimentos modernos\n• Sanar enfermedades con lógica científica alineada a Dios\n• Mantener tu cuerpo joven y revertir el envejecimiento\n• Activar tu multidimensionalidad y tercer ojo\n• Descubrir tu propósito de vida y ayudar a otros\n\nAcceso inmediato: Una vez comprado, entras directamente a nuestra plataforma educativa (WordPress LMS).\n\nMira por favor los videos en los enlaces antes de realizar tu pago.`,
            video: 'https://www.instagram.com/reel/DRyaON4DmUW/',
            link: 'https://avatarmexchange.com/product/medicina-de-quinta-dimension/?currency=mxn',
            question: '¿Deseas comenzar hoy mismo tu transformación? ✨',
            options: [
                { text: 'Quiero inscribirme', action: 'redirect', url: 'https://avatarmexchange.com/product/medicina-de-quinta-dimension/?currency=mxn' },
                { text: 'Volver al menú principal', next: 'start' }
            ]
        },
        'productos': {
            message: `Nuestra tienda a ofrece los super alimentos esenciales para mantener la salud y prolongar la vida. te invito a revisarlos 🌿\n\nhttps://avatarmexchange.com/7091-2/\n\nEstos productos apoyan la desintoxicación, fortalecen tu sistema energético y promueven el equilibrio. ¿Buscas algo para algún objetivo específico de salud?`,
            link: 'https://avatarmexchange.com/7091-2/?currency=mxn',
            options: [
                 { text: 'Ver la tienda', action: 'redirect', url: 'https://avatarmexchange.com/7091-2/?currency=mxn' },
                 { text: 'Volver al menú principal', next: 'start' }
            ]
        },
        'pagos': {
            message: `El proceso de compra es seguro y sencillo. 🔒\n\nPasos:\n1. Agrega el producto a tu carrito\n2. Procede al checkout\n3. Elige tu pasarela preferida\n\nPasarelas disponibles:\n• Mercado Pago (tarjeta débito/crédito o efectivo en OXXO)\n• PayPal (tarjetas internacionales)\n\n¿Pagos en efectivo? ¡Sí! Selecciona Mercado Pago y luego "Pagar en OXXO". Recibirás un código para pagar en cualquier sucursal.\n\n¿Tienes algún producto en mente o necesitas ayuda con el proceso? Estoy aquí para acompañarte. 🤲`,
            options: [
                { text: 'Ver productos disponibles', next: 'productos' },
                { text: 'Volver al menú principal', next: 'start' }
            ]
        },
        'otras': {
            message: `Preguntas frecuentes:\n• ¿Hay garantía? Todos nuestros productos y servicios tienen garantía de calidad. Los cursos son acceso permanente.\n• ¿Puedo reagendar terapia? Sí, coordinándolo directamente con nuestro terapeuta vía WhatsApp después de la compra.\n• ¿Los productos tienen envío? Sí, hacemos envíos a toda la República Mexicana.\n• ¿Atención internacional? Sí, aceptamos pagos internacionales y hacemos envíos según disponibilidad.\n\nRecuerda que este chat es tu único medio de atención previo a la compra. Una vez adquieras tu producto o servicio, nos comunicaremos contigo por WhatsApp si es necesario.`,
            options: [
                { text: 'Volver al menú principal', next: 'start' }
            ]
        },
        'reconnect': {
            message: "¡Hola! Veo que sigues aquí. ¿Necesitas ayuda con algo más? 😊",
            options: [
                { text: 'Continuar donde me quedé', action: 'resume' },
                { text: 'Empezar de nuevo', next: 'start' }
            ]
        }
    };

    // --- 4. Estado de la Conversación y Lógica Principal ---
    let conversationHistory = [];
    let currentBlock = 'start';
    let inactivityTimer;
    let blockStartTime;
    let sessionId = sessionStorage.getItem('ame-chat-session') || `session_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
    sessionStorage.setItem('ame-chat-session', sessionId);

    const saveState = () => {
        const state = { history: conversationHistory, current: currentBlock };
        localStorage.setItem('ame-chat-state', JSON.stringify(state));
    };

    const loadState = () => {
        const state = JSON.parse(localStorage.getItem('ame-chat-state'));
        if (state) {
            conversationHistory = state.history || [];
            currentBlock = state.current || 'start';
            renderHistory();
        }
    };

    const renderHistory = () => {
        messagesEl.innerHTML = '';
        conversationHistory.forEach(item => {
            if (item.type === 'bot') {
                addBotMessage(item.text, false);
                if (item.video) {
                    addVideoEmbed(item.video, false);
                }
            }
        });
        displayBlock(currentBlock);
    };

    const addBotMessage = (text, save = true) => {
        const messageDiv = document.createElement('div');
        messageDiv.className = 'ame-chat-message ame-bot-message';
        messageDiv.innerText = text;
        messagesEl.appendChild(messageDiv);
        messagesEl.scrollTop = messagesEl.scrollHeight;
        if (save) {
            conversationHistory.push({ type: 'bot', text });
        }
    };

    const addVideoEmbed = (videoUrl, save = true) => {
        const embedUrl = videoUrl.trim().replace(/\/$/, "") + '/embed';
        const iframe = document.createElement('iframe');
        iframe.className = 'ame-chat-video-embed';
        iframe.src = embedUrl;
        iframe.setAttribute('frameborder', '0');
        iframe.setAttribute('allowfullscreen', 'true');
        messagesEl.appendChild(iframe);
        messagesEl.scrollTop = messagesEl.scrollHeight;
        if (save) {
             conversationHistory.push({ type: 'bot', video: videoUrl });
        }
    };

    const displayBlock = (blockId) => {
        optionsEl.innerHTML = '';
        currentBlock = blockId;
        const block = chatFlows[blockId];
        blockStartTime = Date.now();

        setTimeout(() => {
            addBotMessage(block.message);

            if (block.video) {
                addVideoEmbed(block.video);
            }
            if (block.link) {
                 addBotMessage(`Enlace directo: ${block.link}`);
            }

            if (block.question) {
                setTimeout(() => {
                    addBotMessage(block.question);
                    showOptions(block.options);
                }, 1000);
            } else {
                showOptions(block.options);
            }
            saveState();
        }, 4000);
    };

    const showOptions = (options) => {
        optionsEl.innerHTML = '';
        options.forEach(option => {
            const button = document.createElement('button');
            button.className = 'ame-chat-option';
            button.innerText = option.text;
            button.addEventListener('click', () => handleOptionClick(option));
            optionsEl.appendChild(button);
        });
        resetInactivityTimer();
    };

    const handleOptionClick = (option) => {
        const timeSpent = Math.round((Date.now() - blockStartTime) / 1000);
        logAnalytics(currentBlock, option.text, timeSpent);

        optionsEl.innerHTML = '...';

        if (option.action === 'redirect') {
            logAnalytics(currentBlock, 'Redirect Clicked', 0, true);
            window.open(option.url, '_blank');
            displayBlock('start');
        } else if (option.action === 'resume') {
            // Do nothing
        } else if (option.next) {
            displayBlock(option.next);
        }
    };

    const logAnalytics = (blockId, option, timeSpent, exitPoint = false) => {
        fetch(ameChat.apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-WP-Nonce': ameChat.nonce
            },
            body: JSON.stringify({
                sessionId: sessionId,
                blockId: blockId,
                option: option,
                timeSpent: timeSpent,
                exitPoint: exitPoint
            })
        });
    };

    // --- 5. Manejo de Inactividad ---
    const resetInactivityTimer = () => {
        clearTimeout(inactivityTimer);
        inactivityTimer = setTimeout(() => {
            displayBlock('reconnect');
        }, 10 * 60 * 1000);
    };

    // --- 6. Inicialización ---
    const openChat = () => {
        windowEl.classList.remove('hidden');
        launcher.classList.add('hidden');
        if (conversationHistory.length === 0) {
            displayBlock('start');
        }
        resetInactivityTimer();
    };

    const closeChat = () => {
        logAnalytics(currentBlock, 'Chat Closed', Math.round((Date.now() - blockStartTime) / 1000), true);
        windowEl.classList.add('hidden');
        launcher.classList.remove('hidden');
        clearTimeout(inactivityTimer);
    };

    launcher.addEventListener('click', openChat);
    closeButton.addEventListener('click', closeChat);

    loadState();
});
