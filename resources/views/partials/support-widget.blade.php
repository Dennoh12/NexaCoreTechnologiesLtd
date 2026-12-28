@php
    $nxWa = config('services.whatsapp.number');
    $nxWaLink = 'https://wa.me/' . $nxWa . '?text=' . rawurlencode('Hello NexaCore, I would like to enquire about your services.');
@endphp

<style>
    .nx-sw { position: fixed; right: 1.25rem; bottom: 1.25rem; z-index: 60; display: flex; flex-direction: column; align-items: flex-end; gap: .75rem; font-family: inherit; }
    .nx-sw-btns { display: flex; flex-direction: column; gap: .75rem; }
    .nx-sw-fab { width: 3.5rem; height: 3.5rem; border-radius: 9999px; display: flex; align-items: center; justify-content: center; color: #fff; border: 0; cursor: pointer; box-shadow: 0 10px 25px -5px rgba(15,23,42,.35); transition: transform .15s ease, box-shadow .15s ease; text-decoration: none; position: relative; }
    .nx-sw-fab:hover { transform: translateY(-2px) scale(1.04); box-shadow: 0 14px 30px -6px rgba(15,23,42,.45); }
    .nx-sw-fab:focus-visible { outline: 3px solid #93C5FD; outline-offset: 2px; }
    .nx-sw-fab svg { width: 1.75rem; height: 1.75rem; }
    .nx-sw-wa { background: #25D366; }
    .nx-sw-ai { background: linear-gradient(135deg, #1D4ED8, #2563EB); }
    .nx-sw-tip { position: absolute; right: calc(100% + .6rem); top: 50%; transform: translateY(-50%); background: #0F172A; color: #fff; font-size: .75rem; font-weight: 600; padding: .35rem .6rem; border-radius: .4rem; white-space: nowrap; opacity: 0; pointer-events: none; transition: opacity .15s; }
    .nx-sw-fab:hover .nx-sw-tip, .nx-sw-fab:focus-visible .nx-sw-tip { opacity: 1; }
    .nx-sw-dot { position: absolute; top: .15rem; right: .15rem; width: .75rem; height: .75rem; border-radius: 9999px; background: #22C55E; border: 2px solid #fff; }

    .nx-sw-panel { width: min(22rem, calc(100vw - 2.5rem)); height: min(32rem, calc(100vh - 7rem)); background: #fff; border-radius: 1rem; box-shadow: 0 25px 50px -12px rgba(15,23,42,.4); display: flex; flex-direction: column; overflow: hidden; border: 1px solid #E2E8F0; }
    .nx-sw-head { background: linear-gradient(135deg, #0F172A, #1D4ED8); color: #fff; padding: .9rem 1rem; display: flex; align-items: center; gap: .75rem; }
    .nx-sw-avatar { width: 2.25rem; height: 2.25rem; border-radius: 9999px; background: rgba(255,255,255,.15); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .nx-sw-avatar svg { width: 1.25rem; height: 1.25rem; }
    .nx-sw-title { font-weight: 700; font-size: .95rem; line-height: 1.2; }
    .nx-sw-sub { font-size: .75rem; color: #BFDBFE; display: flex; align-items: center; gap: .35rem; }
    .nx-sw-sub::before { content: ''; width: .45rem; height: .45rem; border-radius: 9999px; background: #4ADE80; }
    .nx-sw-close { margin-left: auto; background: transparent; border: 0; color: #fff; cursor: pointer; padding: .25rem; border-radius: .375rem; }
    .nx-sw-close:hover { background: rgba(255,255,255,.15); }
    .nx-sw-close svg { width: 1.25rem; height: 1.25rem; }

    .nx-sw-body { flex: 1; overflow-y: auto; padding: 1rem; background: #F8FAFC; display: flex; flex-direction: column; gap: .6rem; overscroll-behavior: contain; }
    .nx-sw-msg { max-width: 85%; padding: .6rem .8rem; border-radius: .9rem; font-size: .875rem; line-height: 1.45; white-space: pre-wrap; word-wrap: break-word; }
    .nx-sw-msg.bot { background: #fff; color: #1E293B; border: 1px solid #E2E8F0; border-bottom-left-radius: .25rem; align-self: flex-start; }
    .nx-sw-msg.user { background: #1D4ED8; color: #fff; border-bottom-right-radius: .25rem; align-self: flex-end; }
    .nx-sw-msg a { color: inherit; text-decoration: underline; }
    .nx-sw-typing { display: inline-flex; gap: .25rem; align-items: center; }
    .nx-sw-typing span { width: .4rem; height: .4rem; border-radius: 9999px; background: #94A3B8; animation: nx-sw-bounce 1s infinite ease-in-out; }
    .nx-sw-typing span:nth-child(2) { animation-delay: .15s; }
    .nx-sw-typing span:nth-child(3) { animation-delay: .3s; }
    @keyframes nx-sw-bounce { 0%, 80%, 100% { transform: translateY(0); opacity: .5; } 40% { transform: translateY(-4px); opacity: 1; } }

    .nx-sw-chips { display: flex; flex-wrap: wrap; gap: .4rem; }
    .nx-sw-chip { font-size: .75rem; background: #EFF6FF; color: #1D4ED8; border: 1px solid #BFDBFE; padding: .3rem .6rem; border-radius: 9999px; cursor: pointer; }
    .nx-sw-chip:hover { background: #DBEAFE; }
    .nx-sw-handoff { display: inline-flex; align-items: center; gap: .4rem; align-self: flex-start; font-size: .8rem; font-weight: 600; color: #fff; background: #25D366; padding: .45rem .8rem; border-radius: 9999px; text-decoration: none; }
    .nx-sw-handoff svg { width: 1rem; height: 1rem; }

    .nx-sw-form { display: flex; gap: .5rem; padding: .75rem; border-top: 1px solid #E2E8F0; background: #fff; }
    .nx-sw-input { flex: 1; border: 1px solid #CBD5E1; border-radius: .6rem; padding: .55rem .75rem; font-size: .875rem; color: #1E293B; outline: none; min-width: 0; }
    .nx-sw-input:focus { border-color: #2563EB; box-shadow: 0 0 0 3px rgba(37,99,235,.15); }
    .nx-sw-send { background: #1D4ED8; color: #fff; border: 0; border-radius: .6rem; padding: 0 .8rem; cursor: pointer; display: flex; align-items: center; }
    .nx-sw-send:disabled { opacity: .5; cursor: not-allowed; }
    .nx-sw-send svg { width: 1.15rem; height: 1.15rem; }
    .nx-sw-foot { font-size: .68rem; color: #94A3B8; text-align: center; padding: 0 .75rem .6rem; background: #fff; }

    @media (max-width: 640px) {
        .nx-sw { right: .85rem; bottom: .85rem; }
        .nx-sw-fab { width: 3.1rem; height: 3.1rem; }
        .nx-sw-fab svg { width: 1.5rem; height: 1.5rem; }
        .nx-sw-tip { display: none; }
    }
    @media print { .nx-sw { display: none; } }
</style>

<div class="nx-sw" x-data="nxSupport()" x-on:keydown.escape.window="open = false">
    {{-- Chat panel --}}
    <div class="nx-sw-panel" x-show="open" x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-4"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         role="dialog" aria-label="NexaCore support chat">
        <div class="nx-sw-head">
            <div class="nx-sw-avatar">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456Z"/></svg>
            </div>
            <div>
                <div class="nx-sw-title">NexaCore Assistant</div>
                <div class="nx-sw-sub">AI support · replies instantly</div>
            </div>
            <button type="button" class="nx-sw-close" x-on:click="open = false" aria-label="Close chat">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="nx-sw-body" x-ref="body" aria-live="polite">
            <div class="nx-sw-msg bot">Hi there! 👋 I'm NexaCore's AI assistant. Ask me about our services, how we work, or how to get a quote.</div>

            <div class="nx-sw-chips" x-show="history.length === 0">
                <template x-for="q in suggestions" :key="q">
                    <button type="button" class="nx-sw-chip" x-text="q" x-on:click="ask(q)"></button>
                </template>
            </div>

            <template x-for="(m, i) in history" :key="i">
                <div class="nx-sw-msg" :class="m.role === 'user' ? 'user' : 'bot'" x-text="m.content"></div>
            </template>

            <div class="nx-sw-msg bot" x-show="loading">
                <span class="nx-sw-typing"><span></span><span></span><span></span></span>
            </div>

            <a x-show="handoff" href="{{ $nxWaLink }}" target="_blank" rel="noopener" class="nx-sw-handoff">
                <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
                Chat with a person on WhatsApp
            </a>
        </div>

        <form class="nx-sw-form" x-on:submit.prevent="ask(input)">
            <label for="nx-sw-input" class="sr-only">Type your message</label>
            <input id="nx-sw-input" x-ref="input" type="text" class="nx-sw-input" x-model="input" maxlength="1000"
                   placeholder="Type your message…" autocomplete="off" :disabled="loading">
            <button type="submit" class="nx-sw-send" :disabled="loading || !input.trim()" aria-label="Send message">
                <svg fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5"/></svg>
            </button>
        </form>
        <div class="nx-sw-foot">AI answers may be imperfect. For anything important, talk to our team.</div>
    </div>

    {{-- Floating buttons --}}
    <div class="nx-sw-btns" x-show="!open">
        <a href="{{ $nxWaLink }}" target="_blank" rel="noopener" class="nx-sw-fab nx-sw-wa" aria-label="Chat with us on WhatsApp">
            <svg viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413Z"/></svg>
            <span class="nx-sw-tip">WhatsApp us</span>
        </a>
        <button type="button" class="nx-sw-fab nx-sw-ai" x-on:click="toggle()" aria-label="Open AI support chat">
            <svg fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H8.25m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0H12m4.125 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 0 1-2.555-.337A5.972 5.972 0 0 1 5.41 20.97a5.969 5.969 0 0 1-.474-.065 4.48 4.48 0 0 0 .978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25Z"/></svg>
            <span class="nx-sw-dot"></span>
            <span class="nx-sw-tip">Live AI support</span>
        </button>
    </div>
</div>

<script>
    function nxSupport() {
        return {
            open: false,
            input: '',
            loading: false,
            handoff: false,
            history: [],
            suggestions: ['What services do you offer?', 'How much does a website cost?', 'How do I get a quote?'],
            toggle() {
                this.open = !this.open;
                if (this.open) this.$nextTick(() => this.$refs.input.focus());
            },
            scroll() {
                this.$nextTick(() => { this.$refs.body.scrollTop = this.$refs.body.scrollHeight; });
            },
            async ask(text) {
                text = (text || '').trim().slice(0, 1000);
                if (!text || this.loading) return;
                this.history.push({ role: 'user', content: text });
                this.input = '';
                this.loading = true;
                this.scroll();
                try {
                    const res = await fetch(@json(route('chat.send')), {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        },
                        body: JSON.stringify({ messages: this.history.slice(-10) }),
                    });
                    let reply;
                    if (res.status === 429) {
                        reply = "You're sending messages a little fast. Please wait a moment, or reach us on WhatsApp.";
                        this.handoff = true;
                    } else if (res.status === 419) {
                        reply = 'Your session expired. Please refresh the page and try again.';
                    } else {
                        const data = await res.json();
                        reply = data.reply || 'Sorry, something went wrong. Please try WhatsApp instead.';
                        if (data.handoff) this.handoff = true;
                    }
                    this.history.push({ role: 'assistant', content: reply });
                } catch (e) {
                    this.history.push({ role: 'assistant', content: "I couldn't connect just now. Please try again, or message us on WhatsApp." });
                    this.handoff = true;
                } finally {
                    this.loading = false;
                    if (this.history.length >= 4) this.handoff = true;
                    this.scroll();
                    this.$nextTick(() => this.$refs.input && this.$refs.input.focus());
                }
            },
        };
    }
</script>
