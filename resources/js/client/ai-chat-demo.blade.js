const chatState = {
    currentConversationId: null,
    conversations: [],
    messages: [],
    isSending: false,
};

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function getSendButton() {
    return document.querySelector('.send-btn');
}

function setSendingState(sending) {
    chatState.isSending = Boolean(sending);
    const sendBtn = getSendButton();
    if (sendBtn) {
        sendBtn.disabled = chatState.isSending;
    }
}

function createThinkingBubble() {
    const messages = document.getElementById('messages');
    if (!messages) return null;

    const welcome = document.getElementById('welcome');
    if (welcome) {
        welcome.style.display = 'none';
    }

    const message = document.createElement('div');
    message.className = 'message ai';
    message.id = 'aiThinkingMessage';

    const avatar = document.createElement('div');
    avatar.className = 'avatar';
    avatar.setAttribute('aria-hidden', 'true');
    avatar.textContent = 'AI';

    const bubble = document.createElement('div');
    bubble.className = 'bubble';
    bubble.textContent = 'Thinking…';

    message.appendChild(avatar);
    message.appendChild(bubble);
    messages.appendChild(message);
    messages.scrollTop = messages.scrollHeight;

    return message;
}

function removeThinkingBubble() {
    const thinkingEl = document.getElementById('aiThinkingMessage');
    if (thinkingEl) {
        thinkingEl.remove();
    }
}

function renderWelcomeScreen() {
    const messages = document.getElementById('messages');
    if (!messages) return;

    messages.innerHTML = `
        <div class="welcome" id="welcome">
            <div class="welcome-icon" aria-hidden="true">✦</div>
            <h1>Architectural &amp; Interior Consultation</h1>
            <p>
                Welcome to ARCHORA AI Consultant. Share your property details, home renovation goals,
                interior design direction, spatial planning needs, finishing choices, or material selection
                for tailored architectural guidance.
            </p>
        </div>
    `;
}

function renderMessage(role, text) {
    const cleanText = String(text ?? '').trim();
    if (!cleanText) return;

    const messages = document.getElementById('messages');
    if (!messages) return;

    const welcome = document.getElementById('welcome');
    if (welcome) {
        welcome.style.display = 'none';
    }

    const isUser = role === 'user';
    const message = document.createElement('div');
    message.className = isUser ? 'message user' : 'message ai';

    const bubble = document.createElement('div');
    bubble.className = 'bubble';
    bubble.textContent = cleanText;

    const avatar = document.createElement('div');
    avatar.className = 'avatar';
    avatar.setAttribute('aria-hidden', 'true');
    avatar.textContent = isUser ? 'U' : 'AI';

    if (isUser) {
        message.appendChild(bubble);
        message.appendChild(avatar);
    } else {
        message.appendChild(avatar);
        message.appendChild(bubble);
    }

    messages.appendChild(message);
    messages.scrollTop = messages.scrollHeight;
}

function renderConversationsList() {
    const listEl = document.getElementById('conversationsList');
    if (!listEl) return;

    listEl.innerHTML = '';

    chatState.conversations.forEach((conv) => {
        const id = conv?.id ?? conv?.conversation_id;
        const title = conv?.title || conv?.name || `Conversation #${id}`;
        const item = document.createElement('div');
        item.className = 'chat-item';

        if (id !== undefined && id !== null && String(id) === String(chatState.currentConversationId)) {
            item.classList.add('active');
        }

        item.textContent = title;
        item.addEventListener('click', () => {
            if (id !== undefined && id !== null) {
                loadConversation(id);
            }
        });

        listEl.appendChild(item);
    });
}

async function loadConversations() {
    const listEl = document.getElementById('conversationsList');

    try {
        const response = await fetch('/api/ai-chat/conversations', {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();
        const items = Array.isArray(data)
            ? data
            : Array.isArray(data?.conversations)
                ? data.conversations
                : Array.isArray(data?.data)
                    ? data.data
                    : [];

        chatState.conversations = items;
        renderConversationsList();
    } catch (error) {
        chatState.conversations = [];
        if (listEl) {
            listEl.innerHTML = '';
        }
    }
}

async function loadConversation(conversationId) {
    if (!conversationId) return;

    try {
        const response = await fetch(`/api/ai-chat/conversations/${encodeURIComponent(conversationId)}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
        });

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        const data = await response.json();
        const resolvedId = data?.conversation_id ?? data?.conversation?.id ?? data?.id ?? conversationId;
        const rawMessages = Array.isArray(data?.messages)
            ? data.messages
            : Array.isArray(data?.conversation?.messages)
                ? data.conversation.messages
                : Array.isArray(data?.data?.messages)
                    ? data.data.messages
                    : [];

        chatState.currentConversationId = resolvedId;
        chatState.messages = rawMessages;

        renderWelcomeScreen();
        const messagesEl = document.getElementById('messages');
        if (messagesEl) {
            messagesEl.innerHTML = '';
        }

        if (rawMessages.length > 0) {
            rawMessages.forEach((msg) => {
                const rawRole = String(msg?.role ?? msg?.sender ?? '').toLowerCase();
                const isUser = rawRole === 'user' || rawRole === 'client' || msg?.is_user === true;
                const content = msg?.message ?? msg?.content ?? msg?.text ?? msg?.answer ?? '';
                renderMessage(isUser ? 'user' : 'ai', content);
            });
        } else {
            renderWelcomeScreen();
        }

        renderConversationsList();
    } catch (error) {
        renderMessage('ai', 'Unable to contact ARCHORA AI Consultant. Please try again.');
    }
}

async function sendMessage() {
    if (chatState.isSending) return;

    const input = document.getElementById('messageInput');
    if (!input) return;

    const text = input.value.trim();
    if (!text) return;

    const hadNoConversation = !chatState.currentConversationId;

    renderMessage('user', text);
    chatState.messages.push({ role: 'user', content: text });
    input.value = '';

    setSendingState(true);
    createThinkingBubble();

    try {
        const response = await fetch('/api/ai-chat', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': getCsrfToken(),
            },
            body: JSON.stringify({
                message: text,
                conversation_id: chatState.currentConversationId,
            }),
        });
if (!response.ok) {
    const text = await response.text();
    console.log(text);
    throw new Error(`HTTP ${response.status}`);
}

        const data = await response.json();
        removeThinkingBubble();

        if (!data || data.success === false || typeof data.answer !== 'string' || !data.answer.trim()) {
            throw new Error('Invalid AI response');
        }

        if (data.conversation_id !== undefined && data.conversation_id !== null) {
            chatState.currentConversationId = data.conversation_id;
        }

        renderMessage('ai', data.answer);
        chatState.messages.push({ role: 'assistant', content: data.answer });

        if (hadNoConversation) {
            await loadConversations();
        } else {
            renderConversationsList();
        }
    } catch (error) {
        removeThinkingBubble();
        renderMessage('ai', 'Unable to contact ARCHORA AI Consultant. Please try again.');
    } finally {
        setSendingState(false);
    }
}

function newChat() {
    chatState.currentConversationId = null;
    chatState.messages = [];
    renderWelcomeScreen();
    renderConversationsList();

    const input = document.getElementById('messageInput');
    if (input) {
        input.value = '';
    }
}
document.addEventListener('DOMContentLoaded', () => {
    renderWelcomeScreen();
    loadConversations();
});

window.sendMessage = sendMessage;
window.newChat = newChat;