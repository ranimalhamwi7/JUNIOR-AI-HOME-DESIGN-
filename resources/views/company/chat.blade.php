<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Company Chat — ARCHORA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #F8F5F0;
            --surface: #FCFAF7;
            --surface-muted: #E9E1D6;
            --ink: #2D2A26;
            --muted: #6B645C;
            --border: #D8CEC0;
            --accent: #5A402A;
            --bad-bg: #F5E2E0;
            --bad-ink: #7A2E26;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--bg);
            color: var(--ink);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        header { background: var(--surface); border-bottom: 1px solid var(--border); padding: 1rem 1.5rem; }
        .header-inner, .container, .footer-inner { max-width: 1180px; margin: 0 auto; }
        .header-inner { display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap; }
        .brand { display: flex; align-items: center; gap: 0.75rem; color: var(--ink); text-decoration: none; }
        .brand-mark { width: 38px; height: 38px; }
        .brand-title { font-family: 'Playfair Display', serif; font-size: 1.15rem; letter-spacing: 0.08em; }
        .brand-sub { color: var(--muted); font-size: 0.68rem; letter-spacing: 0.16em; text-transform: uppercase; }
        nav { display: flex; gap: 0.5rem; flex-wrap: wrap; }
        .nav-pill {
            padding: 0.45rem 0.85rem;
            border: 1px solid var(--border);
            border-radius: 999px;
            background: var(--bg);
            color: var(--ink);
            font-size: 0.84rem;
            text-decoration: none;
        }
        .nav-pill:hover { background: var(--surface-muted); }
        .nav-pill.is-active { border-color: var(--accent); background: var(--accent); color: #FCFAF7; }
        main { flex: 1; padding: 2.25rem 1.5rem; }
        .page-head { display: flex; align-items: flex-end; justify-content: space-between; gap: 1rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
        .page-head h1 { margin: 0 0 0.35rem; font-family: 'Playfair Display', serif; font-size: 2rem; font-weight: 600; }
        .page-head p { margin: 0; color: var(--muted); font-size: 0.9rem; }
        .chat-grid { display: grid; grid-template-columns: minmax(250px, 0.85fr) minmax(0, 1.7fr); gap: 1rem; align-items: stretch; }
        .panel { min-width: 0; border: 1px solid var(--border); border-radius: 14px; background: var(--surface); padding: 1rem; }
        .inbox-panel { display: flex; flex-direction: column; min-height: 610px; }
        .panel-head { display: flex; align-items: center; justify-content: space-between; gap: 0.75rem; padding: 0.25rem 0.15rem 0.85rem; border-bottom: 1px solid var(--border); }
        .panel-head h2, .thread-title { margin: 0; font-family: 'Playfair Display', serif; font-size: 1.2rem; font-weight: 600; }
        .count, .thread-meta { color: var(--muted); font-size: 0.78rem; }
        .conversation-list { display: flex; flex-direction: column; gap: 0.55rem; padding-top: 0.75rem; overflow-y: auto; }
        .conversation-item {
            width: 100%;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.6rem;
            padding: 0.85rem;
            border: 1px solid transparent;
            border-radius: 11px;
            background: var(--bg);
            color: var(--ink);
            text-align: left;
            font: inherit;
            cursor: pointer;
        }
        .conversation-item:hover { border-color: var(--border); background: #F7F1EC; }
        .conversation-item.is-active { border-color: #B28C67; background: var(--surface-muted); }
        .conversation-info { min-width: 0; display: flex; flex-direction: column; gap: 0.25rem; }
        .conversation-name { overflow: hidden; color: var(--ink); font-size: 0.88rem; font-weight: 600; text-overflow: ellipsis; white-space: nowrap; }
        .conversation-role { color: var(--muted); font-size: 0.75rem; }
        .conversation-preview { display: -webkit-box; overflow: hidden; color: var(--muted); font-size: 0.75rem; line-height: 1.4; overflow-wrap: anywhere; -webkit-box-orient: vertical; -webkit-line-clamp: 2; }
        .conversation-time { flex: 0 0 auto; color: var(--muted); font-size: 0.69rem; }
        .state { padding: 1rem 0.5rem; color: var(--muted); font-size: 0.86rem; line-height: 1.5; }
        .state.is-error { color: var(--bad-ink); }
        .thread-panel { min-height: 610px; display: flex; flex-direction: column; }
        .thread-head { display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: 0.25rem 0.15rem 0.85rem; border-bottom: 1px solid var(--border); }
        .thread-heading { min-width: 0; }
        .thread-title { overflow-wrap: anywhere; }
        .thread-meta { margin: 0.25rem 0 0; }
        .thread-updated { flex: 0 0 auto; color: var(--muted); font-size: 0.72rem; text-align: right; }
        .thread-body { flex: 1; min-height: 380px; display: flex; flex-direction: column; overflow-y: auto; padding: 1rem 0.15rem; }
        .empty-state { margin: auto; max-width: 360px; padding: 1.5rem; color: var(--muted); text-align: center; line-height: 1.55; }
        .empty-state strong { display: block; margin-bottom: 0.35rem; color: var(--ink); font-family: 'Playfair Display', serif; font-size: 1.1rem; }
        .message-list { display: flex; flex-direction: column; gap: 0.9rem; }
        .message-row { display: flex; justify-content: flex-start; }
        .message-row.is-own { justify-content: flex-end; }
        .message-bubble { max-width: min(84%, 680px); padding: 0.9rem 1rem; border: 1px solid var(--border); border-radius: 14px 14px 14px 4px; background: var(--bg); }
        .message-row.is-own .message-bubble { border-color: var(--accent); border-radius: 14px 14px 4px 14px; background: var(--accent); color: #FCFAF7; }
        .message-author { margin-bottom: 0.3rem; color: var(--accent); font-size: 0.72rem; font-weight: 600; }
        .message-row.is-own .message-author { color: #E9D8C8; }
        .message-content { margin: 0; overflow-wrap: anywhere; white-space: pre-wrap; font-size: 0.88rem; line-height: 1.55; }
        .message-time { display: block; margin-top: 0.45rem; color: var(--muted); font-size: 0.68rem; text-align: right; }
        .message-row.is-own .message-time { color: #E9D8C8; }
        .thread-error { margin: 0.5rem 0; padding: 0.7rem 0.85rem; border: 1px solid #E4C4C0; border-radius: 10px; background: var(--bad-bg); color: var(--bad-ink); font-size: 0.82rem; }
        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); white-space: nowrap; border: 0; }
        .reply-form { display: flex; align-items: flex-end; gap: 0.65rem; padding-top: 0.85rem; border-top: 1px solid var(--border); }
        .reply-input {
            flex: 1;
            min-width: 0;
            min-height: 46px;
            max-height: 150px;
            resize: vertical;
            padding: 0.7rem 0.85rem;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--bg);
            color: var(--ink);
            font: 0.9rem 'Inter', sans-serif;
        }
        .reply-input:focus { outline: 2px solid #B28C67; outline-offset: 1px; }
        .send-button {
            flex: 0 0 auto;
            min-height: 44px;
            padding: 0.65rem 1rem;
            border: 1px solid var(--accent);
            border-radius: 10px;
            background: var(--accent);
            color: #FCFAF7;
            font: 600 0.85rem 'Inter', sans-serif;
            cursor: pointer;
        }
        .send-button:disabled { cursor: wait; opacity: 0.6; }
        footer { border-top: 1px solid var(--border); background: var(--surface-muted); padding: 1.4rem 1.5rem; text-align: center; }
        .footer-inner { display: flex; align-items: center; justify-content: center; gap: 0.75rem; flex-wrap: wrap; font-size: 11px; font-weight: 600; letter-spacing: 0.16em; text-transform: uppercase; }
        [hidden] { display: none !important; }
        @media (max-width: 760px) {
            main { padding: 1.25rem 1rem; }
            .chat-grid { grid-template-columns: 1fr; }
            .inbox-panel { min-height: 0; max-height: 310px; }
            .thread-panel { min-height: 540px; }
            .thread-body { min-height: 330px; }
        }
        @media (max-width: 480px) {
            header { padding: 0.9rem 1rem; }
            .thread-head { align-items: flex-start; flex-direction: column; }
            .thread-updated { text-align: left; }
            .message-bubble { max-width: 94%; }
            .reply-form { align-items: stretch; flex-direction: column; }
            .send-button { align-self: flex-end; }
        }
    </style>
</head>
<body>
    <header>
        <div class="header-inner">
            <a href="{{ url('/') }}" class="brand" aria-label="ARCHORA Home">
                <x-logo class="brand-mark" aria-hidden="true" />
                <div>
                    <div class="brand-title">ARCHORA</div>
                    <div class="brand-sub">Company Workspace</div>
                </div>
            </a>
            <nav aria-label="Company navigation">
                <a href="{{ route('company.dashboard') }}" class="nav-pill">Dashboard</a>
                <a href="{{ route('company.profile') }}" class="nav-pill">Profile</a>
                <a href="{{ route('company.products.index') }}" class="nav-pill">Products</a>
                <a href="{{ route('company.projects') }}" class="nav-pill">Published Projects</a>
                <a href="{{ route('company.offers.index') }}" class="nav-pill">Offers</a>
                <a href="{{ route('company.chat') }}" class="nav-pill is-active" aria-current="page">Chat</a>
            </nav>
        </div>
    </header>

    <main id="companyChat" data-user-id="{{ $user->getKey() }}">
        <div class="container">
            <div class="page-head">
                <div>
                    <h1>Company Chat</h1>
                    <p>Reply to conversations for {{ $company->company_name ?? 'your company' }}.</p>
                </div>
            </div>

            <div class="chat-grid">
                <aside class="panel inbox-panel" aria-label="Conversation inbox">
                    <div class="panel-head">
                        <h2>Conversations</h2>
                        <span class="count" id="conversation-count">—</span>
                    </div>
                    <div class="conversation-list" id="conversation-list" aria-live="polite">
                        <div class="state" id="conversation-state" role="status">Loading conversations…</div>
                    </div>
                </aside>

                <section class="panel thread-panel" aria-label="Conversation thread">
                    <div class="thread-head">
                        <div class="thread-heading">
                            <h2 class="thread-title" id="thread-title">Company Chat</h2>
                            <p class="thread-meta" id="thread-subtitle">Select a conversation to read and reply.</p>
                        </div>
                        <time class="thread-updated" id="thread-updated" hidden></time>
                    </div>

                    <div class="thread-body" id="thread-body" aria-live="polite">
                        <div class="empty-state" id="thread-placeholder">
                            <strong>Select a conversation</strong>
                            Conversations with your company account will appear in the inbox.
                        </div>
                        <div class="state" id="thread-loading" role="status" hidden>Loading conversation…</div>
                        <div class="thread-error" id="thread-error" role="alert" hidden></div>
                        <div class="empty-state" id="empty-messages" hidden>
                            <strong>No messages yet</strong>
                            Send a reply to start the conversation.
                        </div>
                        <div class="message-list" id="message-list"></div>
                    </div>

                    <form class="reply-form" id="reply-form" hidden>
                        <label class="sr-only" for="reply-input">Your message</label>
                        <textarea class="reply-input" id="reply-input" rows="2" placeholder="Write a reply…" required></textarea>
                        <button class="send-button" id="send-button" type="submit">Send</button>
                    </form>
                </section>
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-inner">
            <x-logo style="width: 36px; height: 36px;" />
            <span>ARCHORA · ARCHITECTURAL INTELLIGENCE</span>
        </div>
    </footer>

    <script>
        (() => {
            const currentUserId = document.getElementById('companyChat')?.dataset.userId;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            const conversationList = document.getElementById('conversation-list');
            const conversationCount = document.getElementById('conversation-count');
            const threadTitle = document.getElementById('thread-title');
            const threadSubtitle = document.getElementById('thread-subtitle');
            const threadUpdated = document.getElementById('thread-updated');
            const threadPlaceholder = document.getElementById('thread-placeholder');
            const threadLoading = document.getElementById('thread-loading');
            const threadError = document.getElementById('thread-error');
            const emptyMessages = document.getElementById('empty-messages');
            const messageList = document.getElementById('message-list');
            const replyForm = document.getElementById('reply-form');
            const replyInput = document.getElementById('reply-input');
            const sendButton = document.getElementById('send-button');

            if (!currentUserId) return;

            let activeConversationId = null;
            let threadRequestNumber = 0;
            const readRequests = new Set();
            const conversationSummaries = new Map();

            const apiRequest = async (url, options = {}) => {
                const response = await fetch(url, {
                    credentials: 'same-origin',
                    ...options,
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        ...(options.headers || {}),
                    },
                });
                const responseText = await response.text();
                let payload = {};

                if (responseText !== '') {
                    try {
                        payload = JSON.parse(responseText);
                    } catch {
                        throw new Error('The server returned an unreadable response.');
                    }
                }

                if (!response.ok) {
                    throw new Error(payload?.message || `Request failed (${response.status}).`);
                }

                return payload;
            };

            const formatDateTime = (value) => {
                if (!value) return '';
                const date = new Date(value);
                return Number.isNaN(date.getTime())
                    ? ''
                    : date.toLocaleString([], { month: 'short', day: 'numeric', hour: 'numeric', minute: '2-digit' });
            };

            const formatRole = (role) => {
                if (!role) return 'Participant';
                return String(role).replace(/[_-]+/g, ' ').replace(/\b\w/g, (letter) => letter.toUpperCase());
            };

            const otherParticipants = (conversation) => (conversation.participants || [])
                .filter((participant) => String(participant.user_id) !== String(currentUserId))
                .map((participant) => participant.user)
                .filter(Boolean);

            const conversationName = (conversation) => {
                const others = otherParticipants(conversation);
                return others.length
                    ? others.map((participant) => participant.name || 'Participant').join(', ')
                    : 'Conversation';
            };

            const conversationRoles = (conversation) => {
                const roles = [...new Set(otherParticipants(conversation).map((participant) => formatRole(participant.role)))];
                return roles.length ? roles.join(', ') : 'Conversation';
            };

            const updateConversationSummary = (conversationId, preview, updatedAt) => {
                const id = String(conversationId);
                const previous = conversationSummaries.get(id) || {};
                const summary = {
                    preview: preview === undefined ? previous.preview : String(preview).replace(/\s+/g, ' ').trim(),
                    updatedAt: updatedAt || previous.updatedAt || '',
                };
                conversationSummaries.set(id, summary);

                const previewElement = Array.from(conversationList.querySelectorAll('[data-conversation-preview]'))
                    .find((item) => item.dataset.conversationPreview === id);
                if (previewElement && summary.preview) previewElement.textContent = summary.preview;

                const timeElement = Array.from(conversationList.querySelectorAll('[data-conversation-time]'))
                    .find((item) => item.dataset.conversationTime === id);
                if (timeElement && summary.updatedAt) {
                    timeElement.dateTime = summary.updatedAt;
                    timeElement.textContent = formatDateTime(summary.updatedAt);
                }
            };

            const showConversationState = (message, isError = false) => {
                conversationList.replaceChildren();
                const state = document.createElement('div');
                state.className = isError ? 'state is-error' : 'state';
                state.setAttribute('role', isError ? 'alert' : 'status');
                state.textContent = message;
                conversationList.append(state);
            };

            const loadConversations = async () => {
                conversationCount.textContent = '…';
                showConversationState('Loading conversations…');

                try {
                    const payload = await apiRequest('/api/conversations');
                    if (!Array.isArray(payload.data)) {
                        throw new Error('The conversation list response was invalid.');
                    }

                    const conversations = payload.data;
                    conversationCount.textContent = String(conversations.length);
                    conversationList.replaceChildren();

                    if (conversations.length === 0) {
                        showConversationState('No conversations yet.');
                        return;
                    }

                    conversations.forEach((conversation) => {
                        const button = document.createElement('button');
                        button.type = 'button';
                        button.className = 'conversation-item';
                        button.dataset.conversationId = String(conversation.conversation_id);
                        button.setAttribute('aria-pressed', 'false');

                        const info = document.createElement('span');
                        info.className = 'conversation-info';
                        const name = document.createElement('span');
                        name.className = 'conversation-name';
                        name.textContent = conversationName(conversation);
                        const role = document.createElement('span');
                        role.className = 'conversation-role';
                        role.textContent = conversationRoles(conversation);
                        const summary = conversationSummaries.get(String(conversation.conversation_id)) || {};
                        const preview = document.createElement('span');
                        preview.className = 'conversation-preview';
                        preview.dataset.conversationPreview = String(conversation.conversation_id);
                        preview.textContent = summary.preview || 'Open to view the latest message.';
                        info.append(name, role);
                        info.append(preview);

                        const time = document.createElement('time');
                        time.className = 'conversation-time';
                        time.dataset.conversationTime = String(conversation.conversation_id);
                        const updatedAt = conversation.updated_at || summary.updatedAt || '';
                        time.dateTime = updatedAt;
                        time.textContent = formatDateTime(updatedAt);

                        button.append(info, time);
                        button.addEventListener('click', () => selectConversation(conversation));
                        conversationList.append(button);
                    });

                    updateActiveConversationButton();
                } catch (error) {
                    conversationCount.textContent = '—';
                    showConversationState(error.message || 'Could not load conversations.', true);
                }
            };

            const updateActiveConversationButton = () => {
                conversationList.querySelectorAll('[data-conversation-id]').forEach((button) => {
                    const isActive = button.dataset.conversationId === String(activeConversationId);
                    button.classList.toggle('is-active', isActive);
                    button.setAttribute('aria-pressed', String(isActive));
                });
            };

            const sortMessages = (messages) => [...messages].sort((first, second) => {
                const firstTime = Date.parse(first.created_at || '') || 0;
                const secondTime = Date.parse(second.created_at || '') || 0;
                if (firstTime !== secondTime) return firstTime - secondTime;
                return (Number(first.message_id) || 0) - (Number(second.message_id) || 0);
            });

            const renderMessages = (messages) => {
                messageList.replaceChildren();
                emptyMessages.hidden = messages.length > 0;

                messages.forEach((message) => {
                    const isOwn = String(message.sender_id) === String(currentUserId);
                    const row = document.createElement('article');
                    row.className = isOwn ? 'message-row is-own' : 'message-row';
                    const bubble = document.createElement('div');
                    bubble.className = 'message-bubble';

                    const author = document.createElement('div');
                    author.className = 'message-author';
                    author.textContent = message.sender?.name || (isOwn ? 'You' : 'Participant');

                    const content = document.createElement('p');
                    content.className = 'message-content';
                    content.textContent = message.content || '';

                    const time = document.createElement('time');
                    time.className = 'message-time';
                    time.dateTime = message.created_at || '';
                    time.textContent = formatDateTime(message.created_at || message.sent_date);

                    bubble.append(author, content, time);
                    row.append(bubble);
                    messageList.append(row);
                });

                document.getElementById('thread-body').scrollTop = document.getElementById('thread-body').scrollHeight;
            };

            const markUnreadMessagesRead = async (messages, requestNumber) => {
                const unreadMessages = messages.filter((message) =>
                    String(message.receiver_id) === String(currentUserId)
                    && String(message.status).toLowerCase() !== 'read'
                    && !readRequests.has(String(message.message_id))
                );

                const results = await Promise.allSettled(unreadMessages.map(async (message) => {
                    const messageId = String(message.message_id);
                    readRequests.add(messageId);
                    try {
                        await apiRequest(`/api/messages/${encodeURIComponent(messageId)}/read`, { method: 'PUT' });
                        message.status = 'read';
                    } finally {
                        readRequests.delete(messageId);
                    }
                }));

                const failures = results.filter((result) => result.status === 'rejected').length;
                if (requestNumber === threadRequestNumber && activeConversationId !== null && failures > 0) {
                    threadError.textContent = 'Some messages could not be marked as read. They will be retried.';
                    threadError.hidden = false;
                }
            };

            const loadConversation = async (conversationId, showLoading = false) => {
                const requestNumber = ++threadRequestNumber;
                if (showLoading) {
                    threadLoading.hidden = false;
                    messageList.replaceChildren();
                    emptyMessages.hidden = true;
                }

                try {
                    const payload = await apiRequest(`/api/conversations/${encodeURIComponent(conversationId)}`);
                    if (requestNumber !== threadRequestNumber || String(activeConversationId) !== String(conversationId)) return;

                    const conversation = payload.data;
                    if (!conversation || !Array.isArray(conversation.messages)) {
                        throw new Error('The conversation response was invalid.');
                    }

                    const messages = sortMessages(conversation.messages);
                    renderMessages(messages);
                    const latestMessage = messages[messages.length - 1];
                    updateConversationSummary(
                        conversationId,
                        latestMessage ? latestMessage.content || 'No text preview.' : 'No messages yet.',
                        conversation.updated_at
                    );
                    threadLoading.hidden = true;
                    threadPlaceholder.hidden = true;
                    threadError.hidden = true;
                    replyForm.hidden = false;
                    threadUpdated.textContent = conversation.updated_at
                        ? `Updated ${formatDateTime(conversation.updated_at)}`
                        : '';
                    threadUpdated.hidden = !conversation.updated_at;

                    await markUnreadMessagesRead(messages, requestNumber);
                } catch (error) {
                    if (requestNumber !== threadRequestNumber || String(activeConversationId) !== String(conversationId)) return;
                    threadLoading.hidden = true;
                    threadError.textContent = error.message || 'Could not load this conversation.';
                    threadError.hidden = false;
                }
            };

            function selectConversation(conversation) {
                activeConversationId = conversation.conversation_id;
                updateActiveConversationButton();
                threadTitle.textContent = conversationName(conversation);
                threadSubtitle.textContent = conversationRoles(conversation);
                threadUpdated.hidden = true;
                threadPlaceholder.hidden = true;
                threadError.hidden = true;
                replyForm.hidden = true;
                loadConversation(activeConversationId, true);
            }

            replyInput.addEventListener('keydown', (event) => {
                if (event.key !== 'Enter' || event.shiftKey || event.isComposing) return;
                event.preventDefault();
                if (!sendButton.disabled) replyForm.requestSubmit();
            });

            replyForm.addEventListener('submit', async (event) => {
                event.preventDefault();
                const content = replyInput.value.trim();
                if (!activeConversationId || content === '' || sendButton.disabled) return;

                const conversationId = activeConversationId;
                sendButton.disabled = true;
                threadError.hidden = true;
                try {
                    await apiRequest(
                        `/api/conversations/${encodeURIComponent(conversationId)}/messages`,
                        {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ content }),
                        }
                    );
                    updateConversationSummary(conversationId, content, new Date().toISOString());
                    replyInput.value = '';
                    await loadConversations();
                    if (String(activeConversationId) === String(conversationId)) {
                        await loadConversation(conversationId);
                    }
                } catch (error) {
                    threadError.textContent = error.message || 'Could not send your reply.';
                    threadError.hidden = false;
                } finally {
                    sendButton.disabled = false;
                    replyInput.focus();
                }
            });

            loadConversations();
            window.setInterval(() => {
                if (activeConversationId !== null) {
                    loadConversation(activeConversationId);
                }
            }, 5000);
        })();
    </script>
</body>
</html>
