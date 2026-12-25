@php
    $threadId = $thread->id;
    $fetchUrl = route('communication.threads.messages.index', $threadId);
    $storeUrl = route('communication.threads.messages.store', $threadId);
    $pollInterval = $pollInterval ?? 4000;

@endphp

<div id="yc-thread-{{ $threadId }}" class="yc-card" data-fetch-url="{{ $fetchUrl }}" data-store-url="{{ $storeUrl }}">
    <div class="yc-header">
        <h3 class="yc-title">{{ $thread->title ?? 'Thread #' . $threadId }}</h3>
    </div>

    <div class="yc-messages" data-messages-container>
        <div class="yc-empty">Loading messages...</div>
    </div>

    <div class="yc-reply-banner" data-reply-banner hidden>
        <span>Replying to <strong data-reply-target></strong></span>
        <button type="button" class="yc-cancel-reply" data-cancel-reply>Cancel</button>
    </div>

    <form class="yc-composer" data-composer-form>
        @csrf
        <input type="hidden" name="parent_id" value="" data-parent-input>
        <input
            type="text"
            name="message"
            class="yc-input"
            placeholder="Write a reply..."
            autocomplete="off"
            required
            data-message-input
        >
        <button type="submit" class="yc-send-btn" title="Send message" data-send-btn>
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="22" y1="2" x2="11" y2="13"></line>
                <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
            </svg>
        </button>
    </form>
</div>

<style>
    .yc-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #111827;
        max-width: 760px;
        overflow: hidden;
    }
    .yc-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #f1f5f9;
    }
    .yc-title {
        margin: 0;
        font-size: 16px;
        font-weight: 600;
        color: #111827;
    }
    .yc-participants-badge {
        background: #dcfce7;
        color: #15803d;
        font-size: 12px;
        font-weight: 600;
        padding: 4px 10px;
        border-radius: 9999px;
    }
    .yc-messages {
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 18px;
        max-height: 460px;
        overflow-y: auto;
    }
    .yc-empty {
        color: #6b7280;
        font-size: 14px;
        text-align: center;
        padding: 20px 0;
    }
    .yc-message-row {
        display: flex;
        gap: 12px;
        align-items: flex-start;
    }
    .yc-avatar {
        width: 36px;
        height: 36px;
        border-radius: 9999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 600;
        flex-shrink: 0;
    }
    .yc-avatar--sm {
        width: 28px;
        height: 28px;
        font-size: 11px;
    }
    .yc-avatar--0 { background: #dbeafe; color: #1d4ed8; }
    .yc-avatar--1 { background: #dcfce7; color: #15803d; }
    .yc-avatar--2 { background: #f3e8ff; color: #7e22ce; }
    .yc-avatar--3 { background: #fef3c7; color: #b45309; }
    .yc-message-body {
        flex: 1;
        min-width: 0;
    }
    .yc-sender {
        font-size: 14px;
        font-weight: 600;
        color: #111827;
        line-height: 1.3;
    }
    .yc-time {
        font-size: 12px;
        color: #6b7280;
        margin-bottom: 6px;
    }
    .yc-text {
        font-size: 14px;
        color: #1f2937;
        line-height: 1.5;
        word-wrap: break-word;
    }
    .yc-meta-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 6px;
        font-size: 12px;
        color: #6b7280;
    }
    .yc-reply-btn {
        background: none;
        border: none;
        padding: 0;
        font-size: 12px;
        font-weight: 600;
        color: #2563eb;
        cursor: pointer;
    }
    .yc-reply-btn:hover {
        text-decoration: underline;
    }
    .yc-replies {
        margin-top: 12px;
        margin-left: 48px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .yc-reply-banner {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 8px 20px;
        background: #f8fafc;
        border-top: 1px solid #f1f5f9;
        font-size: 12px;
        color: #475569;
    }
    .yc-cancel-reply {
        background: none;
        border: none;
        color: #dc2626;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .yc-composer {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 20px;
        border-top: 1px solid #f1f5f9;
        background: #ffffff;
    }
    .yc-input {
        flex: 1;
        border: none;
        outline: none;
        font-size: 14px;
        color: #111827;
        background: transparent;
    }
    .yc-input::placeholder {
        color: #9ca3af;
    }
    .yc-send-btn {
        background: none;
        border: none;
        color: #4b5563;
        cursor: pointer;
        padding: 4px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
    }
    .yc-send-btn:hover {
        color: #111827;
        background: #f3f4f6;
    }
    .yc-send-btn:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<script>
(function () {
    const root = document.getElementById('yc-thread-{{ $threadId }}');
    if (!root) return;

    const fetchUrl = root.dataset.fetchUrl;
    const storeUrl = root.dataset.storeUrl;
    const container = root.querySelector('[data-messages-container]');
    const form = root.querySelector('[data-composer-form]');
    const messageInput = root.querySelector('[data-message-input]');
    const parentInput = root.querySelector('[data-parent-input]');
    const replyBanner = root.querySelector('[data-reply-banner]');
    const replyTarget = root.querySelector('[data-reply-target]');
    const cancelReplyBtn = root.querySelector('[data-cancel-reply]');
    const sendBtn = root.querySelector('[data-send-btn]');
    const csrfToken = form.querySelector('input[name="_token"]').value;

    let lastSnapshot = '';

    function escapeHtml(str) {
        const div = document.createElement('div');
        div.textContent = str ?? '';
        return div.innerHTML;
    }

    function avatarClass(senderId) {
        return 'yc-avatar--' + (Math.abs(Number(senderId) || 0) % 4);
    }

    function renderReplies(replies) {
        if (!replies || !replies.length) return '';
        return '<div class="yc-replies">' + replies.map(reply => `
            <div class="yc-message-row">
                <span class="yc-avatar yc-avatar--sm ${avatarClass(reply.sender_id)}">${escapeHtml(reply.sender_initials)}</span>
                <div class="yc-message-body">
                    <div class="yc-sender">${escapeHtml(reply.sender_name)}</div>
                    <div class="yc-time">${escapeHtml(reply.created_at_formatted)}</div>
                    <div class="yc-text">${escapeHtml(reply.message)}</div>
                </div>
            </div>
        `).join('') + '</div>';
    }

    function renderMessages(messages) {
        if (!messages || !messages.length) {
            container.innerHTML = '<div class="yc-empty">No messages yet. Start the conversation!</div>';
            return;
        }

        const wasAtBottom = container.scrollHeight - container.scrollTop <= container.clientHeight + 40;

        container.innerHTML = messages.map(msg => {
            const replyCount = msg.replies ? msg.replies.length : 0;
            const replyLabel = replyCount === 1 ? '1 reply' : `${replyCount} replies`;

            return `
                <div class="yc-thread-item">
                    <div class="yc-message-row">
                        <span class="yc-avatar ${avatarClass(msg.sender_id)}">${escapeHtml(msg.sender_initials)}</span>
                        <div class="yc-message-body">
                            <div class="yc-sender">${escapeHtml(msg.sender_name)}</div>
                            <div class="yc-time">${escapeHtml(msg.created_at_formatted)}</div>
                            <div class="yc-text">${escapeHtml(msg.message)}</div>
                            <div class="yc-meta-actions">
                                ${replyCount > 0 ? `<span>${replyLabel}</span>` : ''}
                                <button type="button" class="yc-reply-btn" data-reply-id="${msg.id}" data-reply-name="${escapeHtml(msg.sender_name)}">Reply</button>
                            </div>
                        </div>
                    </div>
                    ${renderReplies(msg.replies)}
                </div>
            `;
        }).join('');

        if (wasAtBottom) {
            container.scrollTop = container.scrollHeight;
        }
    }

    async function loadMessages() {
        try {
            const res = await fetch(fetchUrl, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();

            const snapshot = JSON.stringify(data);
            if (snapshot === lastSnapshot) return;
            lastSnapshot = snapshot;

            renderMessages(data.messages);
        } catch (err) {
            console.error('Failed to load messages:', err);
        }
    }

    container.addEventListener('click', function (e) {
        const btn = e.target.closest('[data-reply-id]');
        if (!btn) return;
        parentInput.value = btn.dataset.replyId;
        replyTarget.textContent = btn.dataset.replyName;
        replyBanner.hidden = false;
        messageInput.placeholder = `Reply to ${btn.dataset.replyName}...`;
        messageInput.focus();
    });

    cancelReplyBtn.addEventListener('click', function () {
        parentInput.value = '';
        replyBanner.hidden = true;
        messageInput.placeholder = 'Write a reply...';
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        const text = messageInput.value.trim();
        if (!text) return;

        sendBtn.disabled = true;
        try {
            const res = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    message: text,
                    parent_id: parentInput.value ? Number(parentInput.value) : null
                })
            });

            if (res.ok) {
                messageInput.value = '';
                parentInput.value = '';
                replyBanner.hidden = true;
                messageInput.placeholder = 'Write a reply...';
                lastSnapshot = '';
                await loadMessages();
            }
        } catch (err) {
            console.error('Failed to send message:', err);
        } finally {
            sendBtn.disabled = false;
            messageInput.focus();
        }
    });

    loadMessages();
    setInterval(loadMessages, {{ (int) $pollInterval }});
})();
</script>
