import { createEngineerEcho } from './echo-chat';

document.addEventListener('DOMContentLoaded', () => {
    const app = document.getElementById('engineerChatApp');
    if (!app) return;

    const LANG_STORAGE_KEY = 'archora_lang';

    const I18N = {
        en: {
            'ech.pageTitle': 'Messages — ARCHORA',
            'brand.name': 'ARCHORA',
            'brand.subtitle': 'Engineer workspace',
            'nav.ariaLabel': 'Engineer workspace navigation',
            'nav.dashboard': 'Dashboard',
            'nav.profile': 'My Profile',
            'nav.portfolio': 'Portfolio',
            'nav.managePortfolio': 'Manage Portfolio',
            'nav.messages': 'Messages',
            'lang.ariaLabel': 'Language switcher',
            'role.engineer': 'Engineer',
            'controls.signOut': 'Sign Out',
            'controls.menuToggle': 'Toggle navigation',
            'ech.breadcrumb': 'Workspace / Messages',
            'ech.title': 'Messages',
            'ech.subtitle': 'Respond to client consultation inquiries in real time.',
            'ech.disconnected': 'Disconnected',
            'ech.workspaceAria': 'Engineer messaging workspace',
            'ech.conversationsTitle': 'Conversations',
            'ech.searchPlaceholder': 'Search client conversations...',
            'ech.searchAria': 'Search conversations',
            'ech.loadingConversations': 'Loading conversations...',
            'ech.loadConversationsError': 'Unable to load conversations.',
            'common.retry': 'Retry',
            'ech.emptyConversations': 'No client conversations yet. Clients initiate consultations from your profile.',
            'ech.convListAria': 'Conversation list',
            'ech.threadAria': 'Conversation messages',
            'ech.selectConvTitle': 'Select a conversation',
            'ech.selectConvSub': 'Choose a client thread from the list to review messages and reply.',
            'ech.backToConversations': 'Back to Conversations',
            'ech.defaultClient': 'Client',
            'ech.defaultConsultation': 'Client consultation',
            'ech.loadMessagesError': 'Unable to load messages.',
            'ech.replyLabel': 'Reply message',
            'ech.replyPlaceholder': 'Write your reply to the client...',
            'ech.send': 'Send',
            'conn.connecting': 'Connecting...',
            'conn.connected': 'Connected',
            'conn.reconnecting': 'Reconnecting...',
            'conn.disconnected': 'Disconnected',
            'conn.error': 'Connection error',
            'noMessagesYet': 'No messages yet',
            'errSessionExpired': 'Session expired. Please sign in again.',
            'errLoadConvNet': 'Network error while loading conversations.',
            'errLoadThread': 'Unable to load conversation.',
            'errLoadThreadNet': 'Network error while loading messages.',
            'errSendReply': 'Unable to send reply.',
            'errSendNet': 'Network error while sending message. Reloading conversation to check delivery.',
        },
        ar: {
            'ech.pageTitle': 'الرسائل — أركورا',
            'brand.name': 'أركورا',
            'brand.subtitle': 'مساحة عمل المهندس',
            'nav.ariaLabel': 'تنقل مساحة عمل المهندس',
            'nav.dashboard': 'لوحة التحكم',
            'nav.profile': 'ملفي الشخصي',
            'nav.portfolio': 'معرض الأعمال',
            'nav.managePortfolio': 'إدارة المعرض',
            'nav.messages': 'الرسائل',
            'lang.ariaLabel': 'مبدل اللغة',
            'role.engineer': 'مهندس',
            'controls.signOut': 'تسجيل الخروج',
            'controls.menuToggle': 'تبديل القائمة',
            'ech.breadcrumb': 'مساحة العمل / الرسائل',
            'ech.title': 'الرسائل',
            'ech.subtitle': 'الرد على استفسارات العملاء الاستشارية بشكل فوري.',
            'ech.disconnected': 'غير متصل',
            'ech.workspaceAria': 'مساحة مراسلة المهندس',
            'ech.conversationsTitle': 'المحادثات',
            'ech.searchPlaceholder': 'ابحث في محادثات العملاء...',
            'ech.searchAria': 'البحث في المحادثات',
            'ech.loadingConversations': 'جاري تحميل المحادثات...',
            'ech.loadConversationsError': 'تعذر تحميل المحادثات.',
            'common.retry': 'إعادة المحاولة',
            'ech.emptyConversations': 'لا توجد محادثات مع عملاء بعد. يبدأ العملاء الاستشارات من ملفك الشخصي.',
            'ech.convListAria': 'قائمة المحادثات',
            'ech.threadAria': 'رسائل المحادثة',
            'ech.selectConvTitle': 'اختر محادثة',
            'ech.selectConvSub': 'اختر محادثة عميل من القائمة لمراجعة الرسائل والرد.',
            'ech.backToConversations': 'العودة إلى المحادثات',
            'ech.defaultClient': 'عميل',
            'ech.defaultConsultation': 'استشارة عميل',
            'ech.loadMessagesError': 'تعذر تحميل الرسائل.',
            'ech.replyLabel': 'رسالة الرد',
            'ech.replyPlaceholder': 'اكتب ردك للعميل...',
            'ech.send': 'إرسال',
            'conn.connecting': 'جاري الاتصال...',
            'conn.connected': 'متصل',
            'conn.reconnecting': 'إعادة الاتصال...',
            'conn.disconnected': 'غير متصل',
            'conn.error': 'خطأ في الاتصال',
            'noMessagesYet': 'لا توجد رسائل بعد',
            'errSessionExpired': 'انتهت الجلسة. يرجى تسجيل الدخول مرة أخرى.',
            'errLoadConvNet': 'خطأ في الشبكة أثناء تحميل المحادثات.',
            'errLoadThread': 'تعذر تحميل المحادثة.',
            'errLoadThreadNet': 'خطأ في الشبكة أثناء تحميل الرسائل.',
            'errSendReply': 'تعذر إرسال الرد.',
            'errSendNet': 'خطأ في الشبكة أثناء إرسال الرسالة. جاري إعادة تحميل المحادثة للتحقق.',
        },
    };

    const getSavedLang = () => {
        try {
            const saved = window.localStorage.getItem(LANG_STORAGE_KEY);
            if (saved === 'ar' || saved === 'en') return saved;
        } catch (_) {}
        return (document.documentElement.getAttribute('lang') || 'en').toLowerCase().startsWith('ar') ? 'ar' : 'en';
    };

    let currentLang = getSavedLang();
    let currentConnState = 'disconnected';
    const t = () => I18N[currentLang] || I18N.en;

    const currentUserId = Number(app.dataset.currentUserId || 0);
    const conversationsEndpoint = app.dataset.conversationsEndpoint;
    const unreadEndpoint = app.dataset.unreadEndpoint;
    const readEndpointTemplate = app.dataset.readEndpointTemplate;
    const logoutEndpoint = app.dataset.logoutEndpoint;
    const loginUrl = app.dataset.loginUrl || '/login';
    const storageBase = (app.dataset.storageBase || '/storage').replace(/\/+$/, '');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

    const sidebar = document.getElementById('engSidebar');
    const menuBtn = document.getElementById('engMenuBtn');
    const backdrop = document.getElementById('engSidebarBackdrop');
    const signOutBtn = document.getElementById('echSignOutBtn');
    const navUnreadBadge = document.getElementById('echNavUnreadBadge');
    const connStatus = document.getElementById('echConnStatus');
    const feedback = document.getElementById('echFeedback');

    const layout = document.querySelector('.ech-layout');
    const searchInput = document.getElementById('echSearchInput');
    const convLoading = document.getElementById('echConvLoading');
    const convError = document.getElementById('echConvError');
    const convErrorText = document.getElementById('echConvErrorText');
    const convRetryBtn = document.getElementById('echConvRetryBtn');
    const convEmpty = document.getElementById('echConvEmpty');
    const convList = document.getElementById('echConvList');

    const threadEmpty = document.getElementById('echThreadEmpty');
    const threadActive = document.getElementById('echThreadActive');
    const backBtn = document.getElementById('echBackBtn');
    const peerAvatar = document.getElementById('echPeerAvatar');
    const peerName = document.getElementById('echPeerName');
    const peerMeta = document.getElementById('echPeerMeta');
    const threadError = document.getElementById('echThreadError');
    const threadErrorText = document.getElementById('echThreadErrorText');
    const threadRetryBtn = document.getElementById('echThreadRetryBtn');
    const messagesList = document.getElementById('echMessagesList');
    const composerForm = document.getElementById('echComposerForm');
    const replyInput = document.getElementById('echReplyInput');
    const sendBtn = document.getElementById('echSendBtn');

    let conversations = [];
    let activeConversationId = null;
    let activeChannelName = null;
    let renderedMessageIds = new Set();
    let isSending = false;
    let echo = null;

    const getInitials = (name) =>
        String(name || '').trim().split(/\s+/).filter(Boolean).slice(0, 2).map((p) => p[0].toUpperCase()).join('') || 'C';

    const resolveAvatar = (path) => {
        if (!path || typeof path !== 'string') return '';
        if (/^https?:\/\//i.test(path)) return path;
        return `${storageBase}/${path.replace(/^\/+/, '').replace(/^storage\//, '')}`;
    };

    const setAvatarElement = (el, name, photoPath) => {
        if (!el) return;
        el.innerHTML = '';
        const url = resolveAvatar(photoPath);
        if (url) {
            const img = document.createElement('img');
            img.src = url;
            img.alt = name || 'User';
            img.addEventListener('error', () => {
                el.textContent = getInitials(name);
            }, { once: true });
            el.appendChild(img);
        } else {
            el.textContent = getInitials(name);
        }
    };

    const connLabelForState = (state) => {
        const dict = t();
        if (state === 'connected') return dict['conn.connected'];
        if (state === 'connecting') return dict['conn.connecting'];
        if (state === 'reconnecting') return dict['conn.reconnecting'];
        if (state === 'error') return dict['conn.error'];
        return dict['conn.disconnected'];
    };

    const setConnectionState = (state, label) => {
        currentConnState = state;
        if (!connStatus) return;
        connStatus.className = `ech-conn-pill is-${state}`;
        connStatus.textContent = label || connLabelForState(state);
    };

    const showFeedback = (type, message) => {
        if (!feedback) return;
        feedback.textContent = message;
        feedback.className = `ech-feedback is-${type}`;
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
        if (options.method && options.method !== 'GET') {
            headers['X-CSRF-TOKEN'] = csrfToken;
        }
        return fetch(url, {
            credentials: 'same-origin',
            ...options,
            headers,
        });
    };

    const getPeerUser = (conv) => {
        const participants = Array.isArray(conv?.participants) ? conv.participants : [];
        const peer = participants.find((p) => Number(p?.user_id) !== currentUserId) || participants[0];
        return peer?.user || { name: t()['ech.defaultClient'], role: 'client' };
    };

    const isNearBottom = () => {
        if (!messagesList) return true;
        return messagesList.scrollHeight - messagesList.scrollTop - messagesList.clientHeight < 120;
    };

    const scrollToBottom = () => {
        if (!messagesList) return;
        messagesList.scrollTop = messagesList.scrollHeight;
    };

    const updateUnreadBadge = (count) => {
        if (!navUnreadBadge) return;
        const safe = Math.max(0, Number(count) || 0);
        navUnreadBadge.textContent = String(safe);
        navUnreadBadge.hidden = safe === 0;
    };

    const refreshUnreadCount = async () => {
        if (!unreadEndpoint) return;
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
        const dict = t();
        const term = (searchInput?.value || '').trim().toLowerCase();
        const filtered = conversations.filter((conv) => {
            if (!term) return true;
            const peer = getPeerUser(conv);
            const lastText = conv?.latest_message?.content || conv?.latestMessage?.content || '';
            return String(peer.name || '').toLowerCase().includes(term)
                || String(lastText).toLowerCase().includes(term);
        });

        convList.innerHTML = '';
        if (convEmpty) convEmpty.hidden = conversations.length > 0;

        filtered.forEach((conv) => {
            const convId = Number(conv.conversation_id);
            const peer = getPeerUser(conv);
            const latest = conv.latest_message || conv.latestMessage || null;
            const unread = Number(conv.unread_count || 0);

            const li = document.createElement('li');
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = `ech-conv-item${convId === activeConversationId ? ' is-selected' : ''}`;

            const avatar = document.createElement('div');
            avatar.className = 'ech-conv-avatar';
            setAvatarElement(avatar, peer.name, peer.profile_photo_path);

            const body = document.createElement('div');
            body.className = 'ech-conv-body';

            const top = document.createElement('div');
            top.className = 'ech-conv-top';

            const nameEl = document.createElement('span');
            nameEl.className = 'ech-conv-name';
            nameEl.textContent = peer.name || dict['ech.defaultClient'];

            const timeEl = document.createElement('span');
            timeEl.className = 'ech-conv-time';
            const ts = latest?.created_at || conv.updated_at;
            timeEl.textContent = ts
                ? new Date(ts).toLocaleTimeString(currentLang === 'ar' ? 'ar' : [], { hour: '2-digit', minute: '2-digit' })
                : '';

            top.appendChild(nameEl);
            top.appendChild(timeEl);

            const bottom = document.createElement('div');
            bottom.className = 'ech-conv-bottom';

            const preview = document.createElement('span');
            preview.className = 'ech-conv-preview';
            preview.textContent = latest?.content || dict.noMessagesYet;

            bottom.appendChild(preview);

            if (unread > 0) {
                const badge = document.createElement('span');
                badge.className = 'ech-unread-dot';
                badge.textContent = String(unread);
                bottom.appendChild(badge);
            }

            body.appendChild(top);
            body.appendChild(bottom);
            btn.appendChild(avatar);
            btn.appendChild(body);
            btn.addEventListener('click', () => selectConversation(convId));

            li.appendChild(btn);
            convList.appendChild(li);
        });
    };

    const appendMessageNode = (msg, { forceScroll = false } = {}) => {
        if (!messagesList || !msg || msg.message_id === undefined || msg.message_id === null) return;
        const msgId = Number(msg.message_id);
        if (renderedMessageIds.has(msgId)) return;
        renderedMessageIds.add(msgId);

        const shouldStick = forceScroll || isNearBottom();
        const isMine = Number(msg.sender_id) === currentUserId;

        const article = document.createElement('article');
        article.className = `ech-msg ${isMine ? 'is-mine' : 'is-peer'}`;

        const text = document.createElement('div');
        text.textContent = String(msg.content || '');

        const meta = document.createElement('div');
        meta.className = 'ech-msg-meta';
        const timeText = msg.created_at
            ? new Date(msg.created_at).toLocaleTimeString(currentLang === 'ar' ? 'ar' : [], { hour: '2-digit', minute: '2-digit' })
            : '';
        meta.textContent = isMine ? `${timeText} • ${msg.status || 'sent'}` : timeText;

        article.appendChild(text);
        article.appendChild(meta);
        messagesList.appendChild(article);

        if (shouldStick) scrollToBottom();
    };

    const markIncomingAsRead = async (messages) => {
        const unreadPeerMsgs = (messages || []).filter(
            (m) => Number(m.receiver_id) === currentUserId && m.status !== 'read'
        );
        if (unreadPeerMsgs.length === 0) return;

        await Promise.all(
            unreadPeerMsgs.map(async (m) => {
                const url = readEndpointTemplate.replace('__ID__', String(m.message_id));
                try {
                    const res = await apiFetch(url, { method: 'PUT' });
                    if (res.ok) m.status = 'read';
                } catch (_) {}
            })
        );
        await refreshUnreadCount();
    };

    const leaveActiveChannel = () => {
        if (echo && activeChannelName) {
            echo.leave(activeChannelName);
        }
        activeChannelName = null;
    };

    const subscribeConversationChannel = (conversationId) => {
        leaveActiveChannel();

        if (!echo) return;

        const channelName = `conversation.${conversationId}`;
        activeChannelName = channelName;

        echo.private(channelName).listen('.message.sent', async (payload) => {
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
                appendMessageNode(message);

                if (Number(message.receiver_id) === currentUserId) {
                    await markIncomingAsRead([message]);
                }
            } else {
                await refreshUnreadCount();
            }
        });
    };

    const selectConversation = async (conversationId) => {
        const dict = t();
        activeConversationId = Number(conversationId);
        renderedMessageIds = new Set();
        clearFeedback();
        if (threadError) threadError.hidden = true;
        if (threadEmpty) threadEmpty.hidden = true;
        if (threadActive) threadActive.hidden = false;
        layout?.classList.add('is-thread-open');
        renderConversations();

        const conv = conversations.find((c) => Number(c.conversation_id) === activeConversationId);
        const peer = getPeerUser(conv);
        if (peerName) peerName.textContent = peer.name || dict['ech.defaultClient'];
        if (peerMeta) peerMeta.textContent = peer.email || dict['ech.defaultConsultation'];
        setAvatarElement(peerAvatar, peer.name, peer.profile_photo_path);

        if (messagesList) messagesList.innerHTML = '';
        subscribeConversationChannel(activeConversationId);

        try {
            const res = await apiFetch(`${conversationsEndpoint}/${activeConversationId}`);
            const data = await res.json().catch(() => ({}));
            if (!res.ok) {
                if (threadError) {
                    threadError.hidden = false;
                    if (threadErrorText) threadErrorText.textContent = data?.message || dict.errLoadThread;
                }
                return;
            }

            const list = Array.isArray(data?.data?.messages)
                ? data.data.messages
                : [];

            list.forEach((msg) => appendMessageNode(msg, { forceScroll: true }));

            if (conv) conv.unread_count = 0;
            renderConversations();
            await markIncomingAsRead(list);
        } catch (_) {
            if (threadError) {
                threadError.hidden = false;
                if (threadErrorText) threadErrorText.textContent = dict.errLoadThreadNet;
            }
        }
    };

    const loadConversations = async () => {
        const dict = t();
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
                    if (convErrorText) convErrorText.textContent = data?.message || dict['ech.loadConversationsError'];
                }
                if (res.status === 401) showFeedback('error', dict.errSessionExpired);
                return;
            }

            conversations = Array.isArray(data?.data) ? data.data : [];
            renderConversations();
            await refreshUnreadCount();
        } catch (_) {
            if (convLoading) convLoading.hidden = true;
            if (convError) {
                convError.hidden = false;
                if (convErrorText) convErrorText.textContent = dict.errLoadConvNet;
            }
        }
    };

    const applyStaticLang = (lang) => {
        currentLang = lang === 'ar' ? 'ar' : 'en';
        const dict = t();

        document.documentElement.setAttribute('lang', currentLang);
        document.documentElement.setAttribute('dir', currentLang === 'ar' ? 'rtl' : 'ltr');

        try {
            window.localStorage.setItem(LANG_STORAGE_KEY, currentLang);
        } catch (_) {}

        document.querySelectorAll('[data-i18n]').forEach((el) => {
            const key = el.getAttribute('data-i18n');
            if (key && typeof dict[key] === 'string') {
                el.textContent = dict[key];
            }
        });

        document.querySelectorAll('[data-i18n-aria-label]').forEach((el) => {
            const key = el.getAttribute('data-i18n-aria-label');
            if (key && typeof dict[key] === 'string') {
                el.setAttribute('aria-label', dict[key]);
            }
        });

        document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
            const key = el.getAttribute('data-i18n-placeholder');
            if (key && typeof dict[key] === 'string') {
                el.setAttribute('placeholder', dict[key]);
            }
        });

        document.querySelectorAll('[data-eng-lang]').forEach((btn) => {
            const active = btn.getAttribute('data-eng-lang') === currentLang;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        setConnectionState(currentConnState, connLabelForState(currentConnState));
        renderConversations();
    };

    composerForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (isSending || !activeConversationId || !replyInput) return;

        const content = replyInput.value.trim();
        if (!content) return;

        const dict = t();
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
                const msg = data?.errors?.content?.[0] || data?.message || dict.errSendReply;
                showFeedback('error', msg);
                return;
            }

            replyInput.value = '';
            const sentMsg = data?.data || data?.message_data || data?.message;
            if (sentMsg && typeof sentMsg === 'object' && sentMsg.message_id) {
                appendMessageNode(sentMsg, { forceScroll: true });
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
            showFeedback('error', dict.errSendNet);
            await selectConversation(activeConversationId);
        } finally {
            isSending = false;
            if (sendBtn) sendBtn.disabled = false;
        }
    });

    document.querySelectorAll('[data-eng-lang]').forEach((btn) => {
        btn.addEventListener('click', () => {
            applyStaticLang(btn.getAttribute('data-eng-lang'));
        });
    });

    searchInput?.addEventListener('input', renderConversations);
    convRetryBtn?.addEventListener('click', loadConversations);
    threadRetryBtn?.addEventListener('click', () => {
        if (activeConversationId) selectConversation(activeConversationId);
    });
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
        conn.bind('connecting', () => setConnectionState('connecting'));
        conn.bind('connected', () => setConnectionState('connected'));
        conn.bind('unavailable', () => setConnectionState('reconnecting'));
        conn.bind('disconnected', () => setConnectionState('disconnected'));
        conn.bind('error', () => setConnectionState('error'));
    }

    window.addEventListener('beforeunload', leaveActiveChannel, { once: true });
    applyStaticLang(currentLang);
    loadConversations();
});
