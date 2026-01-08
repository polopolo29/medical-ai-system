(function() {
    const chatFlow = window.chatWidgetData ? window.chatWidgetData.flow : {};

    let state = {
        currentBlock: 'start',
        history: []
    };

    function init() {
        createChatMarkup();

        const chatIcon = document.getElementById('chat-widget-icon');
        const closeButton = document.querySelector('.chat-widget-close');
        const optionsContainer = document.querySelector('.chat-widget-options');
        const messagesContainer = document.querySelector('.chat-widget-messages');


        chatIcon.addEventListener('click', toggleChat);
        closeButton.addEventListener('click', toggleChat);
        optionsContainer.addEventListener('click', handleOptionClick);
        messagesContainer.addEventListener('click', handleMessageClick);


        loadState();
        renderBlock(state.currentBlock, false); // Don't show user choice on initial load
    }

    function createChatMarkup() {
        const container = document.createElement('div');
        container.id = 'chat-widget-container';
        container.innerHTML = `
            <div id="chat-widget-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M20 2H4c-1.1 0-2 .9-2 2v18l4-4h14c1.1 0 2-.9 2-2V4c0-1.1-.9-2-2-2z"/></svg>
            </div>
            <div id="chat-widget-popup">
                <div class="chat-widget-header">
                    <h3>Asistente Virtual</h3>
                    <button class="chat-widget-close">&times;</button>
                </div>
                <div class="chat-widget-messages"></div>
                <div class="chat-widget-options"></div>
            </div>
        `;
        document.body.appendChild(container);
    }

    function toggleChat() {
        const popup = document.getElementById('chat-widget-popup');
        popup.classList.toggle('active');
    }

    function renderBlock(blockId, showUserChoice = true) {
        const block = chatFlow[blockId];
        if (!block) return;

        state.currentBlock = blockId;

        if (showUserChoice) {
             // Find which option led to this blockId to display user's choice
            for (const key in chatFlow) {
                if (chatFlow[key].options) {
                    const chosenOption = chatFlow[key].options.find(opt => opt.nextBlock === blockId);
                    if (chosenOption) {
                        addMessage(chosenOption.text, 'user');
                        break;
                    }
                }
            }
        }

        // Bot message with delay
        setTimeout(() => {
            addMessage(block.message, 'bot');
            addOptions(block.options);
            saveState();
        }, 500); // Artificial delay
    }

    function addMessage(text, sender) {
        const messagesContainer = document.querySelector('.chat-widget-messages');
        const messageDiv = document.createElement('div');
        messageDiv.className = `chat-message ${sender}`;
        messageDiv.innerHTML = `<div class="message-bubble">${text.replace(/\n/g, '<br>')}</div>`;
        messagesContainer.appendChild(messageDiv);
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    function addOptions(options) {
        const optionsContainer = document.querySelector('.chat-widget-options');
        optionsContainer.innerHTML = '';
        if (!options) return;

        options.forEach(option => {
            const button = document.createElement('button');
            button.className = 'chat-option-button';
            button.textContent = option.text;
            button.dataset.nextBlock = option.nextBlock;
            optionsContainer.appendChild(button);
        });
    }

    function handleOptionClick(e) {
        if (e.target.classList.contains('chat-option-button')) {
            const nextBlock = e.target.dataset.nextBlock;
            if (nextBlock) {
                renderBlock(nextBlock);
            }
        }
    }

    function handleMessageClick(e) {
        if (e.target.tagName === 'A' && e.target.href.includes('/product/')) {
            e.preventDefault(); // Prevent immediate navigation
            const productUrl = e.target.href;
            trackConversion(productUrl);
            window.location.href = productUrl; // Navigate after tracking
        }
    }

    function trackConversion(productUrl) {
        if (!window.chatWidgetData || !window.chatWidgetData.ajax_url) {
            return;
        }

        const data = new FormData();
        data.append('action', 'track_chat_conversion');
        data.append('product_url', productUrl);
        data.append('security', window.chatWidgetData.security);

        // We use sendBeacon if available for reliability, otherwise fallback to fetch
        if (navigator.sendBeacon) {
            navigator.sendBeacon(window.chatWidgetData.ajax_url, data);
        } else {
            fetch(window.chatWidgetData.ajax_url, {
                method: 'POST',
                body: data,
                keepalive: true // Keep request alive even if page unloads
            }).catch(error => console.error('Chat analytics error:', error));
        }
    }

    function saveState() {
        localStorage.setItem('avatarmexchange_chat_state', JSON.stringify(state));
    }

    function loadState() {
        const savedState = localStorage.getItem('avatarmexchange_chat_state');
        if (savedState) {
            state = JSON.parse(savedState);
            // We need to re-render the history
            const messagesContainer = document.querySelector('.chat-widget-messages');
            messagesContainer.innerHTML = ''; // Clear existing
            // Note: History rendering is simplified here. For a full restore,
            // you'd iterate through a saved history of messages.
            // For now, we just start at the last block.
        }
    }


    document.addEventListener('DOMContentLoaded', init);
})();
