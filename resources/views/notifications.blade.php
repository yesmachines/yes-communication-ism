@php
    $pollInterval = $pollInterval ?? 5000;
    $entityType = $entityType ?? null;
    $entityId = $entityId ?? null;
    $indexUrl = route('communication.notifications.index', array_filter([
        'entity_type' => $entityType,
        'entity_id' => $entityId,
    ]));
    $readAllUrl = route('communication.notifications.readAll');
@endphp

<div class="yc-notif-wrapper"
     hidden
     data-index-url="{{ $indexUrl }}"
     data-read-all-url="{{ $readAllUrl }}"
     data-entity-type="{{ $entityType }}"
     data-entity-id="{{ $entityId }}"
     data-csrf="{{ csrf_token() }}">
    <button type="button" class="yc-bell-btn" data-bell-btn aria-label="Unread notifications" title="Mark as read">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
            <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
        </svg>
        <span class="yc-bell-badge" data-bell-badge>0</span>
    </button>
</div>

<style>
    .yc-notif-wrapper {
        position: relative;
        display: inline-block;
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .yc-notif-wrapper[hidden] {
        display: none;
    }
    .yc-bell-btn {
        position: relative;
        background: none;
        border: none;
        padding: 5px;
        cursor: pointer;
        color: #dc2626;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
    }
    .yc-bell-btn:hover {
        background: #fee2e2;
    }
    .yc-bell-badge {
        position: absolute;
        top: 0;
        right: 0;
        background: #ef4444;
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        min-width: 15px;
        height: 15px;
        line-height: 15px;
        text-align: center;
        border-radius: 9999px;
        padding: 0 3px;
    }
</style>

<script>
(function () {
    document.querySelectorAll('.yc-notif-wrapper:not([data-yc-init])').forEach(function (root) {
        root.setAttribute('data-yc-init', '1');

        const indexUrl = root.dataset.indexUrl;
        const readAllUrl = root.dataset.readAllUrl;
        const entityType = root.dataset.entityType || null;
        const entityId = root.dataset.entityId || null;
        const csrfToken = root.dataset.csrf;

        const bellBtn = root.querySelector('[data-bell-btn]');
        const badge = root.querySelector('[data-bell-badge]');

        async function fetchNotifications() {
            try {
                const res = await fetch(indexUrl, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();

                const count = Number(data.unread_count || 0);
                badge.textContent = count > 99 ? '99+' : String(count);
                root.hidden = count === 0;
            } catch (err) {
                console.error('Failed to fetch notifications:', err);
            }
        }

        bellBtn.addEventListener('click', async function (e) {
            e.stopPropagation();
            root.hidden = true;

            await fetch(readAllUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({
                    entity_type: entityType,
                    entity_id: entityId
                })
            });
        });

        fetchNotifications();
        setInterval(fetchNotifications, {{ (int) $pollInterval }});
    });
})();
</script>
