/**
 * Appends messages broadcast on a private conversation channel to the chat window.
 *
 * The container element must carry:
 *   data-channel   — e.g. "conversation.1.5"
 *   data-user-id   — the current user's id
 *   data-avatar    — avatar URL of the other participant (optional)
 */
export function initChat(container) {
    if (!container) return;

    const scrollToBottom = () => { container.scrollTop = container.scrollHeight; };
    scrollToBottom();

    if (!window.Echo || !container.dataset.channel) return;

    const userId = Number(container.dataset.userId);
    const avatar = container.dataset.avatar;
    const seen   = new Set();

    window.Echo.private(container.dataset.channel).listen('MessageSent', (msg) => {
        if (seen.has(msg.id)) return;
        seen.add(msg.id);

        container.appendChild(buildMessage(msg, msg.sender_id === userId, avatar));
        scrollToBottom();

        if (msg.sender_id !== userId && container.dataset.markReadUrl) {
            window.axios.post(container.dataset.markReadUrl).catch(() => {});
        }
    });
}

function buildMessage(msg, mine, avatar) {
    const row = document.createElement('div');
    row.className = mine ? 'flex justify-end' : 'flex items-end gap-2';

    if (!mine && avatar) {
        const img = document.createElement('img');
        img.src = avatar;
        img.alt = '';
        img.className = 'w-7 h-7 rounded-full object-cover flex-shrink-0';
        row.appendChild(img);
    }

    const bubble = document.createElement('div');
    bubble.className = mine ? 'chat-bubble-right' : 'chat-bubble-left';

    if (msg.body) {
        const body = document.createElement('p');
        body.className = 'text-sm whitespace-pre-line';
        body.textContent = msg.body;
        bubble.appendChild(body);
    }

    if (msg.attachment_url) {
        const link = document.createElement('a');
        link.href = msg.attachment_url;
        link.className = 'text-xs underline opacity-80 block mt-1';
        link.textContent = '📎 ' + (msg.file_name || 'Attachment');
        bubble.appendChild(link);
    }

    const time = document.createElement('p');
    time.className = 'text-xs opacity-70 mt-1';
    time.textContent = msg.time;
    bubble.appendChild(time);

    row.appendChild(bubble);
    return row;
}
