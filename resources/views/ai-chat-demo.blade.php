
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Home Design Chat</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: #F8F5F0;
            color: #40362D;
            height: 100vh;
            overflow: hidden;
        }

        .app {
            display: flex;
            height: 100vh;
        }

        /* Sidebar */

        .sidebar {
            width: 280px;
            background: #F0E8DC;
            border-right: 1px solid #E4D8C8;
            display: flex;
            flex-direction: column;
            padding: 25px 18px;
        }

        .logo {
            font-size: 20px;
            font-weight: 700;
            color: #765638;
            margin-bottom: 35px;
            letter-spacing: 1px;
        }

        .logo span {
            color: #B18B65;
        }

        .new-chat {
            background: #8A6848;
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 30px;
            transition: 0.2s;
        }

        .new-chat:hover {
            background: #705236;
        }

        .sidebar-title {
            font-size: 12px;
            color: #9A8875;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 15px;
            letter-spacing: 1px;
        }

        .chat-item {
            padding: 13px;
            border-radius: 10px;
            font-size: 13px;
            color: #6F6255;
            cursor: pointer;
            margin-bottom: 7px;
        }

        .chat-item.active {
            background: #E4D5C2;
            color: #65472D;
            font-weight: 600;
        }

        .chat-item:hover {
            background: #E8DDCF;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 15px;
            background: #E7DCCF;
            border-radius: 12px;
            font-size: 12px;
            line-height: 1.7;
            color: #806D59;
        }

        /* Main Chat */

        .main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .header {
            height: 80px;
            background: #FCFAF7;
            border-bottom: 1px solid #EAE2D8;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 35px;
        }

        .header h2 {
            font-size: 18px;
            color: #59432E;
            margin-bottom: 5px;
        }

        .status {
            font-size: 12px;
            color: #8A9B75;
        }

        .status-dot {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #8CA477;
            border-radius: 50%;
            margin-right: 5px;
        }

        .header-icon {
            width: 42px;
            height: 42px;
            background: #EFE5D8;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        /* Messages */

        .messages {
            flex: 1;
            overflow-y: auto;
            padding: 35px;
        }

        .welcome {
            text-align: center;
            margin: 35px auto 45px;
            max-width: 500px;
        }

        .welcome-icon {
            width: 65px;
            height: 65px;
            background: #E9D8C0;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin: 0 auto 20px;
        }

        .welcome h1 {
            font-size: 25px;
            color: #60472F;
            margin-bottom: 12px;
        }

        .welcome p {
            color: #968675;
            font-size: 14px;
            line-height: 1.8;
        }

        .message {
            display: flex;
            margin-bottom: 25px;
            align-items: flex-start;
            gap: 12px;
        }

        .message.user {
            justify-content: flex-end;
        }

        .avatar {
            width: 35px;
            height: 35px;
            min-width: 35px;
            background: #E7D5BE;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .message.ai .avatar {
            background: #E9E5DE;
        }

        .bubble {
            max-width: 65%;
            padding: 16px 19px;
            border-radius: 16px;
            font-size: 14px;
            line-height: 1.8;
        }

        .message.user .bubble {
            background: #E9D8C0;
            color: #59432E;
            border-bottom-right-radius: 4px;
        }

        .message.ai .bubble {
            background: #F0EDE7;
            color: #5F554A;
            border-bottom-left-radius: 4px;
        }

        /* Input Area */

        .input-area {
            padding: 20px 35px 25px;
            background: #FCFAF7;
            border-top: 1px solid #EAE2D8;
        }

        .input-box {
            display: flex;
            align-items: center;
            background: white;
            border: 1px solid #E5D9CA;
            border-radius: 15px;
            padding: 8px 10px 8px 18px;
            box-shadow: 0 3px 12px rgba(90, 65, 40, 0.04);
        }

        .input-box textarea {
            flex: 1;
            border: none;
            outline: none;
            resize: none;
            font-family: inherit;
            font-size: 14px;
            padding: 12px 0;
            color: #59432E;
            background: transparent;
            height: 45px;
        }

        .input-box textarea::placeholder {
            color: #B3A696;
        }

        .send-btn {
            width: 43px;
            height: 43px;
            border: none;
            border-radius: 12px;
            background: #8A6848;
            color: white;
            font-size: 22px;
            cursor: pointer;
        }

        .send-btn:hover {
            background: #705236;
        }

        .input-note {
            text-align: center;
            font-size: 11px;
            color: #B1A392;
            margin-top: 12px;
        }

        /* Responsive */

        @media (max-width: 700px) {
            .sidebar {
                display: none;
            }

            .header {
                padding: 0 18px;
            }

            .messages {
                padding: 20px 15px;
            }

            .bubble {
                max-width: 85%;
            }

            .input-area {
                padding: 15px;
            }

            .welcome h1 {
                font-size: 21px;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <aside class="sidebar">

        <div class="logo">
            AI <span>HOME DESIGN</span>
        </div>

        <button class="new-chat" onclick="newChat()">
            + New Chat
        </button>

        <div style="margin-bottom: 25px;">
    <input
        type="password"
        id="apiToken"
        placeholder="Paste your API token"
        style="width:100%; padding:12px; border:1px solid #D8C7B2;
        border-radius:10px; margin-bottom:10px; outline:none;"
    >

    <button
        onclick="connectAI()"
        style="width:100%; padding:11px; background:#B18B65;
        color:white; border:0; border-radius:10px; cursor:pointer;">
        Connect to AI
    </button>

    <p id="connectionStatus"
       style="font-size:11px; margin-top:8px; color:#806D59;">
       Not connected
    </p>
</div>
        <div class="sidebar-title">Recent Conversations</div>

        <div class="chat-item active">
            🏠 Modern Living Room
        </div>

        <div class="chat-item">
            🎨 Bedroom Decoration
        </div>

        <div class="chat-item">
            🛋️ Furniture Suggestions
        </div>

        <div class="chat-item">
            🏡 Exterior Design Ideas
        </div>

        <div class="sidebar-bottom">
            <strong>AI Home Design Assistant</strong>
            <br>
            Your smart assistant for home design, decoration and material recommendations.
        </div>

    </aside>

    <main class="main">

        <header class="header">

            <div>
                <h2>AI Design Assistant</h2>
                <div class="status">
                    <span class="status-dot"></span>
                    Ready to help
                </div>
            </div>

            <div class="header-icon">🏡</div>

        </header>

        <section class="messages" id="messages">

            <div class="welcome" id="welcome">

                <div class="welcome-icon">✨</div>

                <h1>Design Your Dream Home</h1>

                <p>
                    Welcome to your AI Home Design Assistant.
                    Tell me about your space, your style and your ideas.
                    Let's create something beautiful together!
                </p>

            </div>

            <div class="message user">

                <div class="bubble">
                    I want to design a modern living room with beige colors.
                </div>

                <div class="avatar">👤</div>

            </div>

            <div class="message ai">

                <div class="avatar">✨</div>

                <div class="bubble">
                    That's a beautiful choice! A modern beige living room
                    can create a warm and elegant atmosphere.

                    <br><br>

                    I recommend combining:
                    <br>
                    • Beige and cream wall colors
                    <br>
                    • A comfortable light-colored sofa
                    <br>
                    • Wooden furniture
                    <br>
                    • Warm lighting
                    <br>
                    • Simple decorative accessories

                    <br><br>

                    Would you like suggestions for furniture and materials?
                </div>

            </div>

        </section>

        <div class="input-area">

            <div class="input-box">

                <textarea
                    id="messageInput"
                    placeholder="Describe your dream home..."
                ></textarea>

                <button class="send-btn" onclick="sendDemoMessage()">
                    ↑
                </button>

            </div>

            <div class="input-note">
                AI Home Design Assistant can make mistakes. Always review recommendations.
            </div>

        </div>

    </main>

</div>

<script>
    function sendDemoMessage() {
        const input = document.getElementById('messageInput');
        const text = input.value.trim();

        if (text === '') {
            return;
        }

        const messages = document.getElementById('messages');

        const welcome = document.getElementById('welcome');
        if (welcome) {
            welcome.style.display = 'none';
        }

        const message = document.createElement('div');
        message.className = 'message user';

        const bubble = document.createElement('div');
        bubble.className = 'bubble';
        bubble.textContent = text;

        const avatar = document.createElement('div');
        avatar.className = 'avatar';
        avatar.textContent = '👤';

        message.appendChild(bubble);
        message.appendChild(avatar);

        messages.appendChild(message);

        input.value = '';
        messages.scrollTop = messages.scrollHeight;
    }

    function newChat() {
        const messages = document.getElementById('messages');

        messages.innerHTML = `
            <div class="welcome" id="welcome">
                <div class="welcome-icon">✨</div>
                <h1>Design Your Dream Home</h1>
                <p>
                    Welcome to your AI Home Design Assistant.
                    Tell me about your space, your style and your ideas.
                    Let's create something beautiful together!
                </p>
            </div>
        `;

        document.getElementById('messageInput').value = '';
    }


    let apiToken = '';

async function connectAI() {
    const tokenInput = document.getElementById('apiToken');
    const status = document.getElementById('connectionStatus');

    apiToken = tokenInput.value.trim();

    if (!apiToken) {
        status.textContent = 'Please enter your API token.';
        status.style.color = '#B85450';
        return;
    }

    status.textContent = 'Connecting...';
    status.style.color = '#9A8875';

    try {
        const response = await fetch('/api/ai-chat/conversations', {
            method: 'GET',
            headers: {
                'Accept': 'application/json',
                'Authorization': 'Bearer ' + apiToken
            }
        });

        const data = await response.json();

        if (response.ok && data.success) {
            status.textContent = '✓ Connected successfully!';
            status.style.color = '#668653';
        } else {
            apiToken = '';
            status.textContent = 'Connection failed. Check your token.';
            status.style.color = '#B85450';
        }

    } catch (error) {
        apiToken = '';
        status.textContent = 'Server connection error.';
        status.style.color = '#B85450';
    }
}
</script>

</body>
</html>