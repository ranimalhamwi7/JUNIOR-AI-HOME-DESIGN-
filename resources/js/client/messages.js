import { createEngineerEcho } from '../engineer/echo-chat';

document.addEventListener('DOMContentLoaded', () => {
    const app = document.getElementById('clientMessagesApp');
    if (!app) return;

    const currentUserId = Number(app.dataset.currentUserId || 0);
    const conversationsEndpoint = app.dataset.conversationsEndpoint;
    const unreadEndpoint = app.dataset.unreadEndpoint;
    const readEndpointTemplate = app.dataset.readEndpointTemplate;
    const logoutEndpoint = app.dataset.logoutEndpoint;
    const loginUrl = app.dataset.loginUrl || '/login';
    const storageBase = (app.dataset.storageBase || '/storage').replace(/\/+$/, '');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const sidebar = document.getElementById('cmSidebar');
    const menuBtn = document.getElementById('cmMenuBtn');
    const backdrop = document.getElementById('cmSidebarBackdrop');
    const signOutBtn = document.getElementById('cmSignOutBtn');
    const navUnreadBadge = document.getElementById('cmNavUnreadBadge');
    const connStatus = document.getElementById('cmConnStatus');
    const feedback = document.getElementById('cmFeedback');

    const layout = document.querySelector('.cm-layout');
    const searchInput = document.getElementById('cmSearchInput');
    const convLoading = document.getElementById('cmConvLoading');
    const convError = document.getElementById('cmConvError');
    const convErrorText = document.getElementById('cmConvErrorText');
    const convRetryBtn = document.getElementById('cmConvRetryBtn');
    const convEmpty = document.getElementById('cmConvEmpty');
    const convList = document.getElementById('cmConvList');

    const threadEmpty = document.getElementById('cmThreadEmpty');
    const threadActive = document.getElementById('cmThreadActive');
    const backBtn = document.getElementById('cmBackBtn');
    const peerAvatar = document.getElementById('cmPeerAvatar');
    const peerName = document.getElementById('cmPeerName');
    const peerMeta = document.getElementById('cmPeerMeta');
    const threadError = document.getElementById('cmThreadError');
    const threadErrorText = document.getElementById('cmThreadErrorText');
    const threadRetryBtn = document.getElementById('cmThreadRetryBtn');
    const messagesList = document.getElementById('cmMessagesList');
    const composerForm = document.getElementById('cmComposerForm');
    const replyInput = document.getElementById('cmReplyInput');
    const sendBtn = document.getElementById('cmSendBtn');

    let conversations = [];
    let activeConversationId = null;
    let activeChannelName = null;
    let renderedMessageIds = new Set();
    let isSending = false;
    let echo = null;

    const getInitials = (name) =>
        String(name || '').trim().split(/\s+/).filter(Boolean).slice(0, 2).map((p) => p[0].toUpperCase()).join('') || 'E';

    const resolveAvatar = (path) => {
        if (!path || typeof path !== 'string') return '';
        if (/^https?:\/\//i.test(path)) return path;
        return `${storageBase}/${path.replace(/^\/+/, '').replace(/^storage\//, '')}`;
    };

    const setAvatar = (el, name, photoPath) => {
        if (!el) return;
        el.innerHTML = '';
        const url = resolveAvatar(photoPath);
        if (url) {
            const img = document.createElement('img');
            img.src = url;
            img.alt = name || 'Engineer';
            img.addEventListener('error', () => { el.textContent = getInitials(name); }, { once: true });
            el.appendChild(img);
        } else {
            el.textContent = getInitials(name);
        }
    };

    const setConnState = (state, label) => {
        if (!connStatus) return;
        connStatus.className = `cm-conn-pill is-${state}`;
        connStatus.textContent = label;
    };

    const showFeedback = (message) => {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.hidden = false;
    };

    const clearFeedback = () => {
        if (!feedback) return;
        feedback.textContent = '';
        feedback.hidden = true;
    };

    const apiFetch = async (url, options = {}) => {
        const headers = {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            ...(options.headers || {}),
        };
        if (options.method && options.method !== 'GET') headers['X-CSRF-TOKEN'] = csrfToken;
        return fetch(url, { credentials: 'same-origin', ...options, headers });
    };

    const getPeer = (conv) => {
        const participants = Array.isArray(conv?.participants) ? conv.participants : [];
        const peer = participants.find((p) => Number(p?.user_id) !== currentUserId) || participants[0];
        return peer?.user || { name: 'Engineer', role: 'engineer' };
    };

    const updateUnreadBadge = (count) => {
        if (!navUnreadBadge) return;
        const safe = Math.max(0, Number(count) || 0);
        navUnreadBadge.textContent = String(safe);
        navUnreadBadge.hidden = safe === 0;
    };

    const refreshUnreadCount = async () => {
        try {
            const res = await apiFetch(unreadEndpoint);
            if (!res.ok) return;
            const data = await res.json().catch(() => ({}));
         if (typeof data?.unread_messages_count === 'number') {
    updateUnreadBadge(data.unread_messages_count);
}
        } catch (_) {}
    };

    const renderConversations = () => {
        if (!convList) return;
        const term = (searchInput?.value || '').trim().toLowerCase();
        const filtered = conversations.filter((conv) => {
            if (!term) return true;
            const peer = getPeer(conv);
            const last = conv?.latest_message?.content || conv?.latestMessage?.content || '';
            return String(peer.name || '').toLowerCase().includes(term) || String(last).toLowerCase().includes(term);
        });

        convList.innerHTML = '';
        if (convEmpty) convEmpty.hidden = conversations.length > 0;

        filtered.forEach((conv) => {
            const convId = Number(conv.conversation_id);
            const peer = getPeer(conv);
            const latest = conv.latest_message || conv.latestMessage || null;
            const unread = Number(conv.unread_count || 0);

            const li = document.createElement('li');
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `cm-conv-item${convId === activeConversationId ? ' is-selected' : ''}`;

            const avatar = document.createElement('div');
            avatar.className = 'cm-conv-avatar';
            setAvatar(avatar, peer.name, peer.profile_photo_path);

            const body = document.createElement('div');
            body.className = 'cm-conv-body';

            const top = document.createElement('div');
            top.className = 'cm-conv-top';
            const nameEl = document.createElement('span');
            nameEl.className = 'cm-conv-name';
            nameEl.textContent = peer.name || 'Engineer';
            const timeEl = document.createElement('span');
            timeEl.className = 'cm-conv-time';
            const ts = latest?.created_at || conv.updated_at;
            timeEl.textContent = ts ? new Date(ts).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : '';
            top.append(nameEl, timeEl);

            const bottom = document.createElement('div');
            bottom.className = 'cm-conv-bottom';
            const preview = document.createElement('span');
            preview.className = 'cm-conv-preview';
            preview.textContent = latest?.content || 'No messages yet';
            bottom.appendChild(preview);

            if (unread > 0) {
                const badge = document.createElement('span');
                badge.className = 'cm-unread-dot';
                badge.textContent = String(unread);
                bottom.appendChild(badge);
            }

            body.append(top, bottom);
            btn.append(avatar, body);
            btn.addEventListener('click', () => selectConversation(convId));
            li.appendChild(btn);
            convList.appendChild(li);
        });
    };

    const appendMessage = (msg, { forceScroll = false } = {}) => {
        if (!messagesList || !msg || msg.message_id === undefined || msg.message_id === null) return;
        const msgId = Number(msg.message_id);
        if (renderedMessageIds.has(msgId)) return;
        renderedMessageIds.add(msgId);

        const stick = forceScroll || (messagesList.scrollHeight - messagesList.scrollTop - messagesList.clientHeight < 120);
        const isMine = Number(msg.sender_id) === currentUserId;

        const article = document.createElement('article');
        article.className = `cm-msg ${isMine ? 'is-mine' : 'is-peer'}`;

        const text = document.createElement('div');
        text.textContent = String(msg.content || '');

        const meta = document.createElement('div');
        meta.className = 'cm-msg-meta';
        meta.textContent = msg.created_at ? new Date(msg.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }) : '';

        article.append(text, meta);
        messagesList.appendChild(article);
        if (stick) messagesList.scrollTop = messagesList.scrollHeight;
    };

    const markIncomingRead = async (msgs) => {
        const unread = (msgs || []).filter((m) => Number(m.receiver_id) === currentUserId && m.status !== 'read');
        if (!unread.length) return;
        await Promise.all(unread.map(async (m) => {
            try {
                await apiFetch(readEndpointTemplate.replace('__ID__', String(m.message_id)), { method: 'PUT' });
            } catch (_) {}
        }));
        await refreshUnreadCount();
    };
const subscribeChannel = (conversationId) => {
    if (echo && activeChannelName) {
        echo.leave(activeChannelName);
    }

    activeChannelName = null;

    if (!echo) return;

    const channelName = `conversation.${conversationId}`;
    activeChannelName = channelName;

    echo.private(channelName).listen('.message.sent', async (payload) => {

        // Extract the actual message from the broadcast payload
        const message = payload?.message;

        if (!message || Number(message.conversation_id) !== conversationId) {
            return;
        }

        const conv = conversations.find(
            (c) => Number(c.conversation_id) === conversationId
        );

        if (conv) {
            conv.latest_message = message;
            conv.updated_at = message.created_at || new Date().toISOString();

            if (
                Number(message.sender_id) !== currentUserId &&
                activeConversationId !== conversationId
            ) {
                conv.unread_count = Number(conv.unread_count || 0) + 1;
            }

            conversations.sort(
                (a, b) =>
                    new Date(b.updated_at || 0) -
                    new Date(a.updated_at || 0)
            );

            renderConversations();
        }

        if (activeConversationId === conversationId) {
            appendMessage(message);

            if (Number(message.receiver_id) === currentUserId) {
                await markIncomingRead([message]);
            }
        } else {
            await refreshUnreadCount();
        }
    });
};
    const selectConversation = async (conversationId) => {
        activeConversationId = Number(conversationId);
        renderedMessageIds = new Set();
        clearFeedback();
        if (threadError) threadError.hidden = true;
        if (threadEmpty) threadEmpty.hidden = true;
        if (threadActive) threadActive.hidden = false;
        layout?.classList.add('is-thread-open');
        renderConversations();

        const conv = conversations.find((c) => Number(c.conversation_id) === activeConversationId);
        const peer = getPeer(conv);
        if (peerName) peerName.textContent = peer.name || 'Engineer';
        if (peerMeta) peerMeta.textContent = peer.email || 'Architectural consultation';
        setAvatar(peerAvatar, peer.name, peer.profile_photo_path);

        if (messagesList) messagesList.innerHTML = '';
        subscribeChannel(activeConversationId);

        try {
            const res = await apiFetch(`${conversationsEndpoint}/${activeConversationId}`);
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                if (threadError) {
                    threadError.hidden = false;
                    if (threadErrorText) threadErrorText.textContent = data?.message || 'Unable to load messages.';
                }
                return;
            }

const list = Array.isArray(data?.data?.messages)
    ? data.data.messages
    : [];
            list.forEach((m) => appendMessage(m, { forceScroll: true }));
            if (conv) conv.unread_count = 0;
            renderConversations();
            await markIncomingRead(list);
        } catch (_) {
            if (threadError) {
                threadError.hidden = false;
                if (threadErrorText) threadErrorText.textContent = 'Network error while loading messages.';
            }
        }
    };

    const loadConversations = async () => {
        if (convLoading) convLoading.hidden = false;
        if (convError) convError.hidden = true;
        if (convEmpty) convEmpty.hidden = true;

        try {
            const res = await apiFetch(conversationsEndpoint);
            const data = await res.json().catch(() => ({}));
            if (convLoading) convLoading.hidden = true;

            if (!res.ok) {
                if (convError) {
                    convError.hidden = false;
                    if (convErrorText) convErrorText.textContent = data?.message || 'Unable to load conversations.';
                }
                return;
            }

      conversations = Array.isArray(data?.data) ? data.data : [];
            renderConversations();
            await refreshUnreadCount();

            const queryConvId = Number(new URLSearchParams(window.location.search).get('conversation') || 0);
            if (queryConvId && conversations.some((c) => Number(c.conversation_id) === queryConvId)) {
                await selectConversation(queryConvId);
            }
        } catch (_) {
            if (convLoading) convLoading.hidden = true;
            if (convError) {
                convError.hidden = false;
                if (convErrorText) convErrorText.textContent = 'Network error while loading conversations.';
            }
        }
    };

    composerForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (isSending || !activeConversationId || !replyInput) return;
        const content = replyInput.value.trim();
        if (!content) return;

        isSending = true;
        if (sendBtn) sendBtn.disabled = true;
        clearFeedback();

        try {
            const res = await apiFetch(`${conversationsEndpoint}/${activeConversationId}/messages`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ content }),
            });
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                showFeedback(data?.errors?.content?.[0] || data?.message || 'Unable to send message.');
                return;
            }

            replyInput.value = '';
            const sentMsg = data?.data || data?.message_data || data?.message;
            if (sentMsg && typeof sentMsg === 'object' && sentMsg.message_id) {
                appendMessage(sentMsg, { forceScroll: true });
                const conv = conversations.find((c) => Number(c.conversation_id) === activeConversationId);
                if (conv) {
                    conv.latest_message = sentMsg;
                    conv.updated_at = sentMsg.created_at || new Date().toISOString();
                    conversations.sort((a, b) => new Date(b.updated_at || 0) - new Date(a.updated_at || 0));
                    renderConversations();
                }
            } else {
                await selectConversation(activeConversationId);
            }
        } catch (_) {
            showFeedback('Network error while sending. Reconciling with server...');
            await selectConversation(activeConversationId);
        } finally {
            isSending = false;
            if (sendBtn) sendBtn.disabled = false;
        }
    });

    searchInput?.addEventListener('input', renderConversations);
    convRetryBtn?.addEventListener('click', loadConversations);
    threadRetryBtn?.addEventListener('click', () => activeConversationId && selectConversation(activeConversationId));
    backBtn?.addEventListener('click', () => layout?.classList.remove('is-thread-open'));

    menuBtn?.addEventListener('click', () => {
        const open = !sidebar?.classList.contains('is-open');
        sidebar?.classList.toggle('is-open', open);
        if (backdrop) backdrop.hidden = !open;
    });
    backdrop?.addEventListener('click', () => {
        sidebar?.classList.remove('is-open');
        if (backdrop) backdrop.hidden = true;
    });

    signOutBtn?.addEventListener('click', async () => {
        signOutBtn.disabled = true;
        try {
            await apiFetch(logoutEndpoint, { method: 'POST' });
        } finally {
            window.location.assign(loginUrl);
        }
    });

    echo = createEngineerEcho(csrfToken);
    if (echo?.connector?.pusher?.connection) {
        const conn = echo.connector.pusher.connection;
        conn.bind('connecting', () => setConnState('connecting', 'Connecting...'));
        conn.bind('connected', () => setConnState('connected', 'Connected'));
        conn.bind('unavailable', () => setConnState('reconnecting', 'Reconnecting...'));
        conn.bind('disconnected', () => setConnState('offline', 'Disconnected'));
        conn.bind('error', () => setConnState('error', 'Connection error'));
    }

    window.addEventListener('beforeunload', () => {
        if (echo && activeChannelName) echo.leave(activeChannelName);
    }, { once: true });

    loadConversations();
});