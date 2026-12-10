const chatState = {
    currentConversationId: null,
    conversations: [],
    messages: [],
    isSending: false,
    deletingId: null,
    activeLoadRequestId: 0,
    isSidebarCollapsed: false,
    isMobileSidebarOpen: false,
};

const MOBILE_BREAKPOINT = 700;

function isMobileViewport() {
    return window.innerWidth <= MOBILE_BREAKPOINT;
}

function syncSidebarState() {
    const appEl = document.getElementById('chatApp');
    const toggleBtn = document.getElementById('sidebarToggleBtn');
    if (!appEl) return;

    const mobile = isMobileViewport();

    if (mobile) {
        appEl.classList.remove('sidebar-collapsed');
        appEl.classList.toggle('mobile-sidebar-open', chatState.isMobileSidebarOpen);
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-expanded', String(chatState.isMobileSidebarOpen));
        }
    } else {
        appEl.classList.remove('mobile-sidebar-open');
        appEl.classList.toggle('sidebar-collapsed', chatState.isSidebarCollapsed);
        if (toggleBtn) {
            toggleBtn.setAttribute('aria-expanded', String(!chatState.isSidebarCollapsed));
        }
    }
}

function toggleSidebar() {
    if (isMobileViewport()) {
        chatState.isMobileSidebarOpen = !chatState.isMobileSidebarOpen;
    } else {
        chatState.isSidebarCollapsed = !chatState.isSidebarCollapsed;
    }
    syncSidebarState();
}

function closeMobileSidebar() {
    if (!chatState.isMobileSidebarOpen) return;
    chatState.isMobileSidebarOpen = false;
    syncSidebarState();
}

function scrollMessagesToBottom() {
    const messages = document.getElementById('messages');
    if (!messages) return;
    requestAnimationFrame(() => {
        messages.scrollTop = messages.scrollHeight;
    });
}

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
}

function getSendButton() {
    return document.querySelector('.send-btn');
}

function getMessageInput() {
    return document.getElementById('messageInput');
}

function autoResizeInput(textarea) {
    if (!textarea) return;
    textarea.style.height = 'auto';
    const nextHeight = Math.min(Math.max(textarea.scrollHeight, 46), 120);
    textarea.style.height = `${nextHeight}px`;
}

function resetInputField() {
    const input = getMessageInput();
    if (!input) return;
    input.value = '';
    input.style.height = '46px';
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
    scrollMessagesToBottom();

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
            <div class="welcome-eyebrow">ARCHORA PRIVATE CONSULTATION</div>
            <h1>Architectural &amp; Interior Advisory</h1>
            <div class="welcome-rule" aria-hidden="true"></div>
            <p>
                A private architectural consultation workspace designed to support project planning,
                renovation strategy, design direction and informed decision-making.
            </p>
        </div>
    `;
}

function renderMessage(role, text, shouldScroll = true) {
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
    if (shouldScroll) {
        scrollMessagesToBottom();
    }
}

function renderEmptyConversationsState(listEl) {
    const emptyEl = document.createElement('div');
    emptyEl.className = 'conversations-empty';
    emptyEl.textContent = 'No saved consultations yet. Start a new consultation to begin.';
    listEl.appendChild(emptyEl);
}

function formatConversationTimestamp(conv) {
    if (!conv || typeof conv !== 'object') return '';

    const rawValue =
        conv.timestamp_label ??
        conv.time_ago ??
        conv.updated_at ??
        conv.updatedAt ??
        conv.last_message_at ??
        conv.created_at ??
        conv.createdAt ??
        '';

    if (typeof rawValue === 'string' && /^(today\s*•|yesterday|\d+\s+(minute|hour|day)s?\s+ago)/i.test(rawValue.trim())) {
        return rawValue.trim();
    }

    const date = rawValue instanceof Date ? rawValue : new Date(rawValue);
    if (!rawValue || Number.isNaN(date.getTime())) {
        return typeof rawValue === 'string' ? rawValue.trim() : '';
    }

    const now = new Date();
    const diffMs = now.getTime() - date.getTime();
    const diffMinutes = Math.floor(diffMs / 60000);

    if (diffMinutes >= 0 && diffMinutes < 60) {
        return diffMinutes <= 1 ? 'Just now' : `${diffMinutes} minutes ago`;
    }

    const diffHours = Math.floor(diffMinutes / 60);
    if (diffHours >= 1 && diffHours < 24 && now.toDateString() === date.toDateString()) {
        return diffHours === 1 ? '1 hour ago' : `${diffHours} hours ago`;
    }

    const timePart = date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', hour12: false });

    if (now.toDateString() === date.toDateString()) {
        return `Today • ${timePart}`;
    }

    const yesterday = new Date(now);
    yesterday.setDate(now.getDate() - 1);
    if (yesterday.toDateString() === date.toDateString()) {
        return 'Yesterday';
    }

    return date.toLocaleDateString([], { month: 'short', day: 'numeric' });
}

async function deleteConversation(conversationId) {
    if (!conversationId || chatState.deletingId !== null) return;

    const confirmed = window.confirm('Delete this conversation?\nThis action cannot be undone.');
    if (!confirmed) return;

    const targetIdStr = String(conversationId);
    chatState.deletingId = targetIdStr;
    renderConversationsList();

    try {
        
        const response = await fetch(
    `/api/ai-chat/conversations/${encodeURIComponent(conversationId)}`,
    {
        method: 'DELETE',
        credentials: 'same-origin',
        headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
        },
    }
);

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        chatState.conversations = chatState.conversations.filter((conv) => {
            const id = conv?.id ?? conv?.conversation_id;
            return String(id) !== targetIdStr;
        });

        const wasActive =
            chatState.currentConversationId !== null &&
            chatState.currentConversationId !== undefined &&
            String(chatState.currentConversationId) === targetIdStr;

        if (wasActive) {
            chatState.activeLoadRequestId += 1;
            chatState.currentConversationId = null;
            chatState.messages = [];
            renderWelcomeScreen();
        }

        renderConversationsList();
    } catch (error) {
        renderMessage('ai', 'Unable to delete this conversation right now. Please try again.');
    } finally {
        chatState.deletingId = null;
        renderConversationsList();
    }
}

function renderConversationsList() {
    const listEl = document.getElementById('conversationsList');
    if (!listEl) return;

    listEl.innerHTML = '';

    if (!Array.isArray(chatState.conversations) || chatState.conversations.length === 0) {
        renderEmptyConversationsState(listEl);
        return;
    }

    chatState.conversations.forEach((conv) => {
        const id = conv?.id ?? conv?.conversation_id;
        if (id === undefined || id === null) return;

        const title = conv?.title || conv?.name || `Consultation #${id}`;
        const timestamp = formatConversationTimestamp(conv);
        const isActive =
            chatState.currentConversationId !== null &&
            chatState.currentConversationId !== undefined &&
            String(id) === String(chatState.currentConversationId);

        const item = document.createElement('div');
        item.className = isActive ? 'chat-item active' : 'chat-item';
        item.setAttribute('role', 'button');
        item.setAttribute('tabindex', '0');

        const metaDiv = document.createElement('div');
        metaDiv.className = 'chat-item-meta';

        const titleSpan = document.createElement('span');
        titleSpan.className = 'chat-item-title';
        titleSpan.textContent = title;
        metaDiv.appendChild(titleSpan);

        if (timestamp) {
            const timeSpan = document.createElement('span');
            timeSpan.className = 'chat-item-time';
            timeSpan.textContent = timestamp;
            metaDiv.appendChild(timeSpan);
        }

        const deleteBtn = document.createElement('button');
        deleteBtn.type = 'button';
        deleteBtn.className = 'chat-delete-btn';
        deleteBtn.setAttribute('aria-label', `Delete ${title}`);
        deleteBtn.title = 'Delete conversation';
        deleteBtn.disabled = chatState.deletingId === String(id);
        deleteBtn.innerHTML = `
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                <path d="M3 6h18" />
                <path d="M8 6V4h8v2" />
                <path d="M19 6l-1 14H6L5 6" />
                <path d="M10 11v6" />
                <path d="M14 11v6" />
            </svg>
        `;

        deleteBtn.addEventListener('click', (event) => {
            event.stopPropagation();
            deleteConversation(id);
        });

        item.addEventListener('click', () => {
            loadConversation(id);
            closeMobileSidebar();
        });

        item.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                loadConversation(id);
                closeMobileSidebar();
            }
        });

        item.appendChild(metaDiv);
        item.appendChild(deleteBtn);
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
            renderConversationsList();
        }
    }
}

async function loadConversation(conversationId) {
    if (!conversationId) return;

    const requestId = ++chatState.activeLoadRequestId;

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
        if (requestId !== chatState.activeLoadRequestId) return;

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

        const messagesEl = document.getElementById('messages');
        if (messagesEl) {
            messagesEl.innerHTML = '';
        }

        if (rawMessages.length > 0) {
            rawMessages.forEach((msg) => {
                const rawRole = String(msg?.role ?? msg?.sender ?? '').toLowerCase();
                const isUser = rawRole === 'user' || rawRole === 'client' || msg?.is_user === true;
                const content = msg?.message ?? msg?.content ?? msg?.text ?? msg?.answer ?? '';
                renderMessage(isUser ? 'user' : 'ai', content, false);
            });
            scrollMessagesToBottom();
        } else {
            renderWelcomeScreen();
        }

        renderConversationsList();
    } catch (error) {
        if (requestId !== chatState.activeLoadRequestId) return;
        renderMessage('ai', 'Unable to contact ARCHORA AI Consultant. Please try again.');
    }
}

async function sendMessage() {
    if (chatState.isSending) return;

    const input = getMessageInput();
    if (!input) return;

    const text = input.value.trim();
    if (!text) return;

    const hadNoConversation = !chatState.currentConversationId;

    renderMessage('user', text);
    chatState.messages.push({ role: 'user', content: text });
    resetInputField();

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
            const errText = await response.text();
            console.log(errText);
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
    chatState.activeLoadRequestId += 1;
    chatState.currentConversationId = null;
    chatState.messages = [];
    renderWelcomeScreen();
    renderConversationsList();
    resetInputField();
    closeMobileSidebar();
}

document.addEventListener('DOMContentLoaded', () => {
    syncSidebarState();
    renderWelcomeScreen();
    loadConversations();

    const backdrop = document.getElementById('sidebarBackdrop');
    if (backdrop) {
        backdrop.addEventListener('click', closeMobileSidebar);
    }

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closeMobileSidebar();
        }
    });

    window.addEventListener('resize', syncSidebarState);

    const input = getMessageInput();
    if (input) {
        input.addEventListener('input', () => autoResizeInput(input));
        input.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && !event.shiftKey) {
                event.preventDefault();
                sendMessage();
            }
        });
    }
});

window.sendMessage = sendMessage;
window.newChat = newChat;
window.deleteConversation = deleteConversation;
window.toggleSidebar = toggleSidebar;