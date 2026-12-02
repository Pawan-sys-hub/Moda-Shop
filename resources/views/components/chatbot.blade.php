{{--
    AI Shopping Assistant widget.
    Used in layouts/app.blade.php as <x-chatbot />, so it appears on every customer page.
    Sends the message to POST /chatbot (ChatbotController) and shows the reply + product cards.
--}}

<style>
    .chat-toggle { position: fixed; right: 20px; bottom: 20px; z-index: 1040; width: 58px; height: 58px; border-radius: 50%; border: none; background: #000; color: #fff; font-size: 1.5rem; box-shadow: 0 6px 20px rgba(0,0,0,.25); transition: transform .2s; }
    .chat-toggle:hover, .chat-toggle:focus-visible { transform: scale(1.08); }
    .chat-box { position: fixed; right: 20px; bottom: 90px; z-index: 1040; width: 360px; max-width: calc(100vw - 40px); height: 520px; max-height: calc(100vh - 120px); background: #fff; border: 1px solid #000; box-shadow: 0 10px 30px rgba(0,0,0,.2); display: none; flex-direction: column; }
    .chat-box.open { display: flex; animation: chatIn .2s ease-out; }
    @keyframes chatIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: none; } }
    .chat-head { background: #000; color: #fff; padding: .8rem 1rem; display: flex; justify-content: space-between; align-items: center; font-family: 'Poppins', sans-serif; }
    .chat-head small { color: rgba(255,255,255,.7); font-size: .72rem; display: block; }
    .chat-messages { flex: 1; overflow-y: auto; padding: 1rem; background: #f7f7f7; }
    .chat-msg { max-width: 85%; padding: .55rem .8rem; margin-bottom: .6rem; font-size: .86rem; line-height: 1.45; white-space: pre-wrap; }
    .chat-msg.bot  { background: #fff; border: 1px solid #e0e0e0; }
    .chat-msg.user { background: #000; color: #fff; margin-left: auto; }
    .chat-products { display: flex; gap: .5rem; overflow-x: auto; margin-bottom: .8rem; padding-bottom: .3rem; }
    .chat-card { flex: 0 0 120px; background: #fff; border: 1px solid #e0e0e0; text-decoration: none; color: #000; font-size: .75rem; transition: border-color .2s; }
    .chat-card:hover { border-color: #000; color: #000; }
    .chat-card img { width: 100%; height: 130px; object-fit: cover; background: #f0f0f0; }
    .chat-card div { padding: .4rem; }
    .chat-card strong { display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .chat-chips { display: flex; flex-wrap: wrap; gap: .4rem; margin-bottom: .6rem; }
    .chat-chip { border: 1px solid #000; background: #fff; font-size: .74rem; padding: .25rem .6rem; cursor: pointer; }
    .chat-chip:hover { background: #000; color: #fff; }
    .chat-form { display: flex; border-top: 1px solid #000; }
    .chat-form input { flex: 1; border: none; padding: .8rem; font-size: .88rem; outline: none; }
    .chat-form button { border: none; background: #000; color: #fff; padding: 0 1.1rem; }
    .chat-form button:disabled { opacity: .5; }
    .chat-typing span { display: inline-block; width: 6px; height: 6px; margin: 0 1px; background: #888; border-radius: 50%; animation: chatDot 1s infinite; }
    .chat-typing span:nth-child(2) { animation-delay: .15s; } .chat-typing span:nth-child(3) { animation-delay: .3s; }
    @keyframes chatDot { 0%, 80%, 100% { opacity: .3; } 40% { opacity: 1; } }
</style>

<button type="button" class="chat-toggle" id="chatToggle" aria-label="Open shopping assistant" aria-expanded="false" aria-controls="chatBox">
    <i class="bi bi-chat-dots"></i>
</button>

<div class="chat-box" id="chatBox" role="dialog" aria-label="MODA shopping assistant">
    <div class="chat-head">
        <div>
            <strong>MODA Assistant ✨</strong>
            <small>AI-powered · answers from our real catalogue</small>
        </div>
        <button type="button" class="btn btn-sm text-white p-0" id="chatClose" aria-label="Close assistant">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="chat-messages" id="chatMessages" aria-live="polite">
        <div class="chat-msg bot">Hi! 👋 Tell me what you're looking for — a style, colour or budget.</div>
        <div class="chat-chips" id="chatChips">
            <button type="button" class="chat-chip">Dresses under Rs 3000</button>
            <button type="button" class="chat-chip">Men's shirts</button>
            <button type="button" class="chat-chip">A gift under Rs 2000</button>
            <button type="button" class="chat-chip">Do you have Cash on Delivery?</button>
        </div>
    </div>

    <form class="chat-form" id="chatForm">
        <label for="chatInput" class="visually-hidden">Your message</label>
        <input type="text" id="chatInput" maxlength="300" placeholder="e.g. black jeans under Rs 3000" autocomplete="off" required>
        <button type="submit" id="chatSend" aria-label="Send message"><i class="bi bi-send"></i></button>
    </form>
</div>

<script>
(function () {
    const toggle   = document.getElementById('chatToggle');
    const box      = document.getElementById('chatBox');
    const closeBtn = document.getElementById('chatClose');
    const form     = document.getElementById('chatForm');
    const input    = document.getElementById('chatInput');
    const sendBtn  = document.getElementById('chatSend');
    const messages = document.getElementById('chatMessages');
    const chips    = document.getElementById('chatChips');

    function openChat(open) {
        box.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', open);
        if (open) input.focus();
    }

    toggle.addEventListener('click', () => openChat(!box.classList.contains('open')));
    closeBtn.addEventListener('click', () => openChat(false));
    document.addEventListener('keydown', e => { if (e.key === 'Escape') openChat(false); });

    // Add a chat bubble. We use textContent (not innerHTML) so any text —
    // from the user OR the AI — can never inject HTML/JavaScript (XSS protection).
    function addMessage(text, who) {
        const div = document.createElement('div');
        div.className = 'chat-msg ' + who;
        div.textContent = text;
        messages.appendChild(div);
        messages.scrollTop = messages.scrollHeight;
        return div;
    }

    // Product cards come from OUR database (via the controller), not from the AI's text.
    function addProducts(products) {
        if (!products.length) return;
        const row = document.createElement('div');
        row.className = 'chat-products';
        products.forEach(p => {
            const card = document.createElement('a');
            card.className = 'chat-card';
            card.href = p.url;

            const img = document.createElement('img');
            img.src = p.image;
            img.alt = p.name;
            img.loading = 'lazy';

            const info = document.createElement('div');
            const name = document.createElement('strong');
            name.textContent = p.name;
            info.append(name, p.price);

            card.append(img, info);
            row.appendChild(card);
        });
        messages.appendChild(row);
        messages.scrollTop = messages.scrollHeight;
    }

    async function send(text) {
        chips.remove();                   // hide suggestion chips after first message
        addMessage(text, 'user');
        input.value = '';
        sendBtn.disabled = true;

        const typing = addMessage('', 'bot');
        typing.innerHTML = '<span class="chat-typing"><span></span><span></span><span></span></span>';
        typing.setAttribute('aria-label', 'Assistant is typing');

        try {
            const res = await fetch('{{ route('chatbot') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    // Laravel rejects POSTs without this token (CSRF protection)
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ message: text }),
            });

            typing.remove();

            if (res.status === 429) {
                addMessage("You're sending messages quickly — please wait a minute and try again.", 'bot');
                return;
            }
            if (!res.ok) throw new Error('HTTP ' + res.status);

            const data = await res.json();
            addMessage(data.reply, 'bot');
            addProducts(data.products || []);
        } catch (err) {
            typing.remove();
            addMessage('Sorry, something went wrong. Please try again.', 'bot');
        } finally {
            sendBtn.disabled = false;
            input.focus();
        }
    }

    form.addEventListener('submit', e => {
        e.preventDefault();
        const text = input.value.trim();
        if (text) send(text);
    });

    chips.querySelectorAll('.chat-chip').forEach(chip =>
        chip.addEventListener('click', () => send(chip.textContent))
    );
})();
</script>
