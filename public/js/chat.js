window.AuroxChat = {
    escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    },

    renderMd(raw) {
        let text = this.escapeHtml(raw);
        text = text.replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
        return text.split(/\n{2,}/).map(p => '<p>' + p.replace(/\n/g, '<br>') + '</p>').join('');
    },

    nowTime() {
        return new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
    },

    scrollBottom(component) {
        const el = component.$refs.scroll;
        if (el) el.scrollTop = el.scrollHeight;
    },

    autoResize(el) {
        if (!el) return;
        el.style.height = 'auto';
        el.style.height = Math.min(el.scrollHeight, 160) + 'px';
    },

    send(component) {
        const text = component.draft.trim();
        const attachments = [...component.pending];
        if ((!text && !attachments.length) || component.typing) return;

        component.messages.push({
            id: 'u-' + Date.now(),
            role: 'user',
            html: text ? this.renderMd(text) : '<p><em>Sent attachments</em></p>',
            attachments,
            time: this.nowTime(),
        });
        component.draft = '';
        component.pending = [];
        component.emojiOpen = false;

        component.$nextTick(() => {
            this.scrollBottom(component);
            const el = component.$refs.inputChat || component.$refs.input;
            if (el) {
                el.style.height = 'auto';
                el.focus();
            }
        });

        component.typing = true;
        this.scrollBottom(component);
        const reply = component.replies[Math.floor(Math.random() * component.replies.length)];
        setTimeout(() => {
            component.typing = false;
            component.messages.push({
                id: 'b-' + Date.now(),
                role: 'bot',
                html: this.renderMd(reply),
                attachments: [],
                time: this.nowTime(),
            });
            component.$nextTick(() => this.scrollBottom(component));
        }, 750 + Math.random() * 550);
    },
};
