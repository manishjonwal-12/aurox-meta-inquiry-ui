function auroxLanding() {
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
            window.AuroxUploader.onFiles(this, event);
        },

        removePending(index) {
            window.AuroxUploader.removePending(this, index);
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
            window.AuroxChat.send(this);
        },

        scrollBottom() {
            window.AuroxChat.scrollBottom(this);
        },

        autoResize(el) {
            window.AuroxChat.autoResize(el);
        },
    };
}
