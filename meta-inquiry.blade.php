<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Aurox · Meta Inquiry</title>
    <meta name="description" content="Describe your signage requirement and Aurox will help you create quotations, specifications, and customer-ready content.">

    <link rel="icon" href="/favicon.ico" />
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --max: 1100px;
            --text: #0f172a;
            --muted: #64748b;
            --border: rgba(15, 23, 42, 0.08);
            --grad: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            --user: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%);
        }

        * { box-sizing: border-box; }

        html, body {
            margin: 0;
            min-height: 100%;
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            color: var(--text);
            background:
                radial-gradient(ellipse 90% 55% at 50% -15%, rgba(37, 99, 235, 0.09), transparent 55%),
                radial-gradient(ellipse 55% 40% at 100% 100%, rgba(124, 58, 237, 0.06), transparent 50%),
                #fafbfd;
            -webkit-font-smoothing: antialiased;
        }

        [x-cloak] { display: none !important; }

        .page {
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            padding: 0 1.25rem;
        }

        .shell {
            width: 100%;
            max-width: var(--max);
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 0;
        }

        /* ── Landing (empty state) ── */
        .landing {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2.5rem 0 1.5rem;
            animation: fadeIn 0.45s ease both;
        }

        .hero {
            text-align: center;
            margin-bottom: 2.25rem;
        }

        .hero-icon {
            width: 52px;
            height: 52px;
            margin: 0 auto 1.35rem;
            border-radius: 16px;
            background: var(--grad);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 1.25rem;
            box-shadow: 0 14px 36px rgba(79, 70, 229, 0.28);
        }

        .hero h1 {
            margin: 0 0 0.85rem;
            font-size: clamp(1.65rem, 3.8vw, 2.35rem);
            font-weight: 750;
            letter-spacing: -0.04em;
            line-height: 1.2;
            color: var(--text);
        }

        .hero p {
            margin: 0 auto;
            max-width: 560px;
            font-size: 0.975rem;
            line-height: 1.6;
            color: var(--muted);
            font-weight: 500;
        }

        /* Product cards */
        .cards {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0.85rem;
            margin-bottom: 2rem;
        }

        @media (min-width: 768px) {
            .cards { grid-template-columns: repeat(3, 1fr); gap: 1rem; }
        }

        .card {
            text-align: left;
            border: 1px solid var(--border);
            background: #fff;
            border-radius: 18px;
            padding: 1.15rem 1.2rem;
            cursor: pointer;
            box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
            font-family: inherit;
            width: 100%;
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px rgba(37, 99, 235, 0.1);
            border-color: rgba(37, 99, 235, 0.28);
        }

        .card-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            margin-bottom: 0.85rem;
            font-size: 1rem;
            color: #fff;
            background: var(--grad);
            box-shadow: 0 8px 18px rgba(79, 70, 229, 0.22);
        }

        .card-icon.i2 { background: linear-gradient(135deg, #0ea5e9, #2563eb); }
        .card-icon.i3 { background: linear-gradient(135deg, #8b5cf6, #6366f1); }
        .card-icon.i4 { background: linear-gradient(135deg, #ec4899, #f43f5e); }
        .card-icon.i5 { background: linear-gradient(135deg, #14b8a6, #0ea5e9); }
        .card-icon.i6 { background: linear-gradient(135deg, #f59e0b, #ef4444); }

        .card strong {
            display: block;
            font-size: 0.95rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 0.3rem;
            color: var(--text);
        }

        .card span {
            display: block;
            font-size: 0.78rem;
            line-height: 1.45;
            color: var(--muted);
            font-weight: 500;
        }

        /* ── Chat thread ── */
        .chat-wrap {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 0;
            padding-top: 1.25rem;
        }

        .scroll {
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
            scroll-behavior: smooth;
            padding: 0.5rem 0 1rem;
            min-height: 0;
        }

        .thread {
            display: flex;
            flex-direction: column;
            gap: 1.15rem;
        }

        .row {
            display: flex;
            gap: 0.7rem;
            animation: rise 0.28s ease both;
        }

        .row.bot { justify-content: flex-start; }
        .row.user { justify-content: flex-end; }

        .avatar {
            flex-shrink: 0;
            width: 30px;
            height: 30px;
            border-radius: 10px;
            background: var(--grad);
            color: #fff;
            display: grid;
            place-items: center;
            font-size: 0.72rem;
            margin-top: 0.2rem;
        }

        .row.user .avatar { display: none; }

        .bubble-col {
            max-width: min(720px, 90%);
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
        }

        .row.user .bubble-col { align-items: flex-end; }

        .bubble {
            padding: 0.85rem 1.05rem;
            border-radius: 18px;
            font-size: 0.9375rem;
            line-height: 1.55;
            word-break: break-word;
        }

        .row.bot .bubble {
            background: #fff;
            border: 1px solid var(--border);
            border-bottom-left-radius: 6px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
        }

        .row.user .bubble {
            background: var(--user);
            color: #fff;
            border-bottom-right-radius: 6px;
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.2);
        }

        .bubble .md p { margin: 0 0 0.5em; }
        .bubble .md p:last-child { margin-bottom: 0; }
        .bubble .md strong { font-weight: 700; }

        .attach {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            margin-top: 0.5rem;
        }

        .attach-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 0.3rem 0.55rem;
            border-radius: 9px;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid var(--border);
        }

        .row.user .attach-chip {
            background: rgba(255,255,255,0.18);
            color: #fff;
            border-color: rgba(255,255,255,0.22);
        }

        .attach-chip img {
            width: 26px;
            height: 26px;
            object-fit: cover;
            border-radius: 5px;
        }

        .time {
            font-size: 0.68rem;
            color: #94a3b8;
            padding: 0 0.3rem;
        }

        .typing {
            display: inline-flex;
            gap: 5px;
            padding: 0.9rem 1.1rem;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            border-bottom-left-radius: 6px;
        }

        .typing i {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #94a3b8;
            display: block;
            animation: dot 1.2s ease-in-out infinite;
        }
        .typing i:nth-child(2) { animation-delay: 0.15s; }
        .typing i:nth-child(3) { animation-delay: 0.3s; }

        /* Composer */
        .composer-wrap {
            flex-shrink: 0;
            padding: 0.35rem 0 1.5rem;
            position: sticky;
            bottom: 0;
            background: linear-gradient(to top, #fafbfd 65%, transparent);
        }

        .composer {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: 0 10px 40px rgba(15, 23, 42, 0.07);
            padding: 0.7rem 0.8rem 0.75rem;
            transition: border-color 0.15s, box-shadow 0.15s;
        }

        .composer:focus-within {
            border-color: rgba(37, 99, 235, 0.35);
            box-shadow: 0 12px 40px rgba(37, 99, 235, 0.1);
        }

        .pending {
            display: flex;
            flex-wrap: wrap;
            gap: 0.4rem;
            padding: 0 0.35rem 0.55rem;
        }

        .pending-item {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.35rem 0.5rem;
            border-radius: 10px;
            background: #f8fafc;
            border: 1px solid var(--border);
            color: #475569;
        }

        .pending-item img {
            width: 30px;
            height: 30px;
            object-fit: cover;
            border-radius: 6px;
        }

        .pending-item button {
            border: none;
            background: transparent;
            color: #94a3b8;
            cursor: pointer;
            padding: 0.1rem;
        }

        .pending-item button:hover { color: #ef4444; }

        .composer textarea {
            width: 100%;
            border: none;
            outline: none;
            resize: none;
            background: transparent;
            font-family: inherit;
            font-size: 0.975rem;
            line-height: 1.5;
            color: var(--text);
            padding: 0.4rem 0.5rem;
            min-height: 48px;
            max-height: 160px;
        }

        .composer textarea::placeholder { color: #94a3b8; }

        .toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            padding: 0.1rem 0.15rem 0;
        }

        .tools {
            display: flex;
            align-items: center;
            gap: 0.1rem;
            position: relative;
        }

        .tool {
            width: 36px;
            height: 36px;
            border: none;
            background: transparent;
            border-radius: 10px;
            color: #64748b;
            cursor: pointer;
            display: grid;
            place-items: center;
            font-size: 0.95rem;
            transition: background 0.15s, color 0.15s;
        }

        .tool:hover, .tool.active {
            background: #f1f5f9;
            color: #2563eb;
        }

        .send {
            width: 42px;
            height: 42px;
            border: none;
            border-radius: 13px;
            background: var(--grad);
            color: #fff;
            cursor: pointer;
            display: grid;
            place-items: center;
            font-size: 0.95rem;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
            transition: opacity 0.15s, transform 0.15s;
        }

        .send:disabled {
            opacity: 0.4;
            cursor: not-allowed;
            box-shadow: none;
        }

        .send:not(:disabled):hover { transform: scale(1.05); }

        .hint {
            text-align: center;
            font-size: 0.68rem;
            color: #94a3b8;
            margin: 0.65rem 0 0;
        }

        .emoji-pop {
            position: absolute;
            bottom: calc(100% + 8px);
            left: 0;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            box-shadow: 0 12px 40px rgba(15, 23, 42, 0.12);
            padding: 0.5rem;
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 0.15rem;
            z-index: 20;
        }

        .emoji-pop button {
            border: none;
            background: transparent;
            font-size: 1.2rem;
            width: 36px;
            height: 36px;
            border-radius: 8px;
            cursor: pointer;
        }

        .emoji-pop button:hover { background: #f1f5f9; }

        .hidden { display: none !important; }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes dot {
            0%, 80%, 100% { transform: translateY(0); opacity: 0.4; }
            40% { transform: translateY(-4px); opacity: 1; }
        }

        @media (max-width: 640px) {
            .page { padding: 0 0.9rem; }
            .hero { margin-bottom: 1.5rem; }
            .cards { gap: 0.65rem; }
            .card { padding: 0.95rem; border-radius: 14px; }
            .composer { border-radius: 20px; }
        }
    </style>
</head>
<body>
<div class="page" x-data="auroxLanding()" x-cloak>
    <div class="shell">

        {{-- Empty landing --}}
        <template x-if="messages.length === 0 && !typing">
            <div class="landing">
                <div class="hero">
                    <div class="hero-icon" aria-hidden="true"><i class="fas fa-wand-magic-sparkles"></i></div>
                    <h1>What can I help you build today?</h1>
                    <p>Describe your signage requirement and Aurox will help you create quotations, specifications, fabrication guidance and customer-ready content.</p>
                </div>

                <div class="cards">
                    <template x-for="(item, idx) in products" :key="item.title">
                        <button type="button" class="card" @click="useProduct(item.title)">
                            <div class="card-icon" :class="'i' + (idx + 1)">
                                <i :class="item.icon"></i>
                            </div>
                            <strong x-text="item.title"></strong>
                            <span x-text="item.subtitle"></span>
                        </button>
                    </template>
                </div>

                <div class="composer-wrap" style="padding-top:0">
                    <div class="composer">
                        <template x-if="pending.length">
                            <div class="pending">
                                <template x-for="(file, i) in pending" :key="i">
                                    <div class="pending-item">
                                        <template x-if="file.preview"><img :src="file.preview" :alt="file.name"></template>
                                        <template x-if="!file.preview"><i class="fas fa-file"></i></template>
                                        <span x-text="file.name" style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"></span>
                                        <button type="button" @click="removePending(i)" aria-label="Remove"><i class="fas fa-times"></i></button>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <textarea
                            x-ref="input"
                            rows="1"
                            placeholder="Describe your signage project…"
                            x-model="draft"
                            @keydown.enter.exact.prevent="send()"
                            @input="autoResize($el)"
                        ></textarea>
                        <div class="toolbar">
                            <div class="tools">
                                <input type="file" x-ref="fileInput" class="hidden" multiple @change="onFiles($event)" accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.csv,.zip">
                                <input type="file" x-ref="imageInput" class="hidden" multiple accept="image/*" @change="onFiles($event)">
                                <button type="button" class="tool" title="Upload" @click="$refs.fileInput.click()"><i class="fas fa-paperclip"></i></button>
                                <button type="button" class="tool" title="Image" @click="$refs.imageInput.click()"><i class="fas fa-image"></i></button>
                                <button type="button" class="tool" :class="{ active: listening }" title="Voice" @click="toggleVoice()"><i class="fas fa-microphone"></i></button>
                                <button type="button" class="tool" :class="{ active: emojiOpen }" title="Emoji" @click="emojiOpen = !emojiOpen"><i class="far fa-face-smile"></i></button>
                                <div class="emoji-pop" x-show="emojiOpen" @click.outside="emojiOpen = false" x-cloak>
                                    <template x-for="e in emojis" :key="e">
                                        <button type="button" @click="insertEmoji(e)" x-text="e"></button>
                                    </template>
                                </div>
                            </div>
                            <button type="button" class="send" @click="send()" :disabled="(!draft.trim() && !pending.length) || typing" title="Send">
                                <i class="fas fa-arrow-up"></i>
                            </button>
                        </div>
                    </div>
                    <p class="hint">Uploads stay in this browser preview only.</p>
                </div>
            </div>
        </template>

        {{-- Active chat --}}
        <template x-if="messages.length > 0 || typing">
            <div class="chat-wrap">
                <div class="scroll" x-ref="scroll">
                    <div class="thread">
                        <template x-for="msg in messages" :key="msg.id">
                            <div class="row" :class="msg.role">
                                <div class="avatar" x-show="msg.role === 'bot'"><i class="fas fa-wand-magic-sparkles"></i></div>
                                <div class="bubble-col">
                                    <div class="bubble">
                                        <div class="md" x-html="msg.html"></div>
                                        <template x-if="msg.attachments && msg.attachments.length">
                                            <div class="attach">
                                                <template x-for="(file, fi) in msg.attachments" :key="fi">
                                                    <span class="attach-chip">
                                                        <template x-if="file.preview"><img :src="file.preview" :alt="file.name"></template>
                                                        <template x-if="!file.preview"><i class="fas fa-paperclip"></i></template>
                                                        <span x-text="file.name"></span>
                                                    </span>
                                                </template>
                                            </div>
                                        </template>
                                    </div>
                                    <span class="time" x-text="msg.time"></span>
                                </div>
                            </div>
                        </template>
                        <div class="row bot" x-show="typing" x-cloak>
                            <div class="avatar"><i class="fas fa-wand-magic-sparkles"></i></div>
                            <div class="typing" aria-label="Typing"><i></i><i></i><i></i></div>
                        </div>
                    </div>
                </div>

                <div class="composer-wrap">
                    <div class="composer">
                        <template x-if="pending.length">
                            <div class="pending">
                                <template x-for="(file, i) in pending" :key="i">
                                    <div class="pending-item">
                                        <template x-if="file.preview"><img :src="file.preview" :alt="file.name"></template>
                                        <template x-if="!file.preview"><i class="fas fa-file"></i></template>
                                        <span x-text="file.name" style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"></span>
                                        <button type="button" @click="removePending(i)" aria-label="Remove"><i class="fas fa-times"></i></button>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <textarea
                            x-ref="inputChat"
                            rows="1"
                            placeholder="Message Aurox…"
                            x-model="draft"
                            @keydown.enter.exact.prevent="send()"
                            @input="autoResize($el)"
                        ></textarea>
                        <div class="toolbar">
                            <div class="tools">
                                <input type="file" x-ref="fileInput2" class="hidden" multiple @change="onFiles($event)" accept=".pdf,.doc,.docx,.xls,.xlsx,.txt,.csv,.zip">
                                <input type="file" x-ref="imageInput2" class="hidden" multiple accept="image/*" @change="onFiles($event)">
                                <button type="button" class="tool" title="Upload" @click="$refs.fileInput2.click()"><i class="fas fa-paperclip"></i></button>
                                <button type="button" class="tool" title="Image" @click="$refs.imageInput2.click()"><i class="fas fa-image"></i></button>
                                <button type="button" class="tool" :class="{ active: listening }" title="Voice" @click="toggleVoice()"><i class="fas fa-microphone"></i></button>
                                <button type="button" class="tool" :class="{ active: emojiOpen }" title="Emoji" @click="emojiOpen = !emojiOpen"><i class="far fa-face-smile"></i></button>
                                <div class="emoji-pop" x-show="emojiOpen" @click.outside="emojiOpen = false" x-cloak>
                                    <template x-for="e in emojis" :key="e">
                                        <button type="button" @click="insertEmoji(e)" x-text="e"></button>
                                    </template>
                                </div>
                            </div>
                            <button type="button" class="send" @click="send()" :disabled="(!draft.trim() && !pending.length) || typing" title="Send">
                                <i class="fas fa-arrow-up"></i>
                            </button>
                        </div>
                    </div>
                    <p class="hint">Uploads stay in this browser preview only.</p>
                </div>
            </div>
        </template>
    </div>
</div>

<script>
function auroxLanding() {
    const escapeHtml = (str) => String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;');

    const renderMd = (raw) => {
        let text = escapeHtml(raw);
        text = text.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        return text.split(/\n{2,}/).map(p => '<p>' + p.replace(/\n/g, '<br>') + '</p>').join('');
    };

    const nowTime = () => new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });

    return {
        draft: '',
        typing: false,
        emojiOpen: false,
        listening: false,
        recognition: null,
        messages: [],
        pending: [],
        emojis: ['😊','👍','🎯','💡','✨','🚀','📐','💡','✅','🔥','📌','👏'],
        products: [
            { title: '3D LED Board', subtitle: 'ACP, SS, Acrylic & Glow Sign Solutions', icon: 'fas fa-cube' },
            { title: 'Reverse Cutting Board', subtitle: 'Halo Lit Premium Signage', icon: 'fas fa-lightbulb' },
            { title: 'Lollipop Signage', subtitle: 'Pole Mounted Branding Signs', icon: 'fas fa-map-marker-alt' },
            { title: 'Neon Signage', subtitle: 'Custom LED Neon Designs', icon: 'fas fa-bolt' },
            { title: 'Fabric Backlit', subtitle: 'Slim Light Box Display', icon: 'fas fa-tv' },
            { title: 'Printing Work', subtitle: 'Flex, Vinyl, UV & Branding Prints', icon: 'fas fa-print' },
        ],
        replies: [
            "Great choice. Share your **city**, **size**, and **budget**, and I'll draft a quotation outline and material specs.",
            "I can help with fabrication guidance and a customer-ready brief. What dimensions and finish are you targeting?",
            "Perfect — let's structure this into a clear inquiry: site type, mounting, timeline, and quantity. What do you already know?",
        ],

        useProduct(title) {
            this.draft = title;
            this.$nextTick(() => {
                const el = this.$refs.input || this.$refs.inputChat;
                if (el) {
                    this.autoResize(el);
                    el.focus();
                }
            });
        },

        onFiles(event) {
            Array.from(event.target.files || []).forEach((file) => {
                const item = { name: file.name, type: file.type, preview: null };
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        item.preview = e.target.result;
                        this.pending = [...this.pending];
                    };
                    reader.readAsDataURL(file);
                }
                this.pending.push(item);
            });
            event.target.value = '';
        },

        removePending(index) {
            this.pending.splice(index, 1);
        },

        insertEmoji(e) {
            this.draft += e;
            this.emojiOpen = false;
            this.$nextTick(() => {
                const el = this.$refs.inputChat || this.$refs.input;
                if (el) el.focus();
            });
        },

        toggleVoice() {
            const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
            if (!SR) {
                alert('Voice input is not supported in this browser.');
                return;
            }
            if (this.listening && this.recognition) {
                this.recognition.stop();
                this.listening = false;
                return;
            }
            this.recognition = new SR();
            this.recognition.lang = 'en-IN';
            this.recognition.onresult = (ev) => {
                this.draft = (this.draft ? this.draft + ' ' : '') + ev.results[0][0].transcript;
            };
            this.recognition.onend = () => { this.listening = false; };
            this.recognition.onerror = () => { this.listening = false; };
            this.recognition.start();
            this.listening = true;
        },

        send() {
            const text = this.draft.trim();
            const attachments = [...this.pending];
            if ((!text && !attachments.length) || this.typing) return;

            this.messages.push({
                id: 'u-' + Date.now(),
                role: 'user',
                html: text ? renderMd(text) : '<p><em>Sent attachments</em></p>',
                attachments,
                time: nowTime(),
            });
            this.draft = '';
            this.pending = [];
            this.emojiOpen = false;

            this.$nextTick(() => {
                this.scrollBottom();
                const el = this.$refs.inputChat || this.$refs.input;
                if (el) {
                    el.style.height = 'auto';
                    el.focus();
                }
            });

            this.typing = true;
            this.scrollBottom();
            const reply = this.replies[Math.floor(Math.random() * this.replies.length)];
            setTimeout(() => {
                this.typing = false;
                this.messages.push({
                    id: 'b-' + Date.now(),
                    role: 'bot',
                    html: renderMd(reply),
                    attachments: [],
                    time: nowTime(),
                });
                this.$nextTick(() => this.scrollBottom());
            }, 750 + Math.random() * 550);
        },

        scrollBottom() {
            const el = this.$refs.scroll;
            if (el) el.scrollTop = el.scrollHeight;
        },

        autoResize(el) {
            if (!el) return;
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 160) + 'px';
        },
    };
}
</script>
</body>
</html>
