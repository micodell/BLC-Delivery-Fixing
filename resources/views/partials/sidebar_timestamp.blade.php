<div class="sidebar-timestamp {{ ($theme ?? 'light') === 'dark' ? 'sidebar-timestamp-dark' : '' }}" aria-label="Tanggal dan waktu saat ini">
    <svg class="sidebar-timestamp-icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3a9 9 0 1 0 9 9h-2a7 7 0 1 1-2.05-4.95L14 10h7V3l-2.63 2.63A8.96 8.96 0 0 0 12 3Zm-1 4v6l5 3 .99-1.66L13 12V7h-2Z"/></svg>
    <time class="sidebar-timestamp-value" datetime=""></time>
</div>
<style>
    .sidebar-timestamp { display:flex; align-items:center; gap:.55rem; padding:.55rem .85rem; margin:.35rem .75rem .65rem; border:1px solid #dbeafe; border-radius:.6rem; color:#334155; background:#f8fafc; font-size:.76rem; font-weight:500; font-variant-numeric:tabular-nums; white-space:nowrap; }
    .sidebar-timestamp-icon { width:1rem; height:1rem; flex:none; fill:#2563eb; }
    .sidebar-timestamp-value { color:#334155; }
    .sidebar-timestamp-dark { border-color:rgba(148,163,184,.2); color:#e2e8f0; background:rgba(255,255,255,.07); }
    .sidebar-timestamp-dark .sidebar-timestamp-icon { fill:#67e8f9; }
    .sidebar-timestamp-dark .sidebar-timestamp-value { color:#e2e8f0; }
    #sidebar:not(.expand) .sidebar-timestamp { justify-content:center; padding:.55rem .25rem; margin-inline:.35rem; }
    #sidebar:not(.expand) .sidebar-timestamp-value { display:none; }
    #sidebar:not(.expand) .sidebar-timestamp { display:flex !important; }
    #sidebar:not(.expand) .sidebar-timestamp-icon { display:block !important; }
</style>
<script>
    (() => {
        const updateSidebarTimestamp = () => {
            const now = new Date();
            document.querySelectorAll('.sidebar-timestamp-value').forEach((element) => {
                element.dateTime = now.toISOString();
                element.textContent = new Intl.DateTimeFormat('id-ID', {
                    dateStyle: 'medium', timeStyle: 'medium'
                }).format(now);
            });
        };
        updateSidebarTimestamp();
        window.setInterval(updateSidebarTimestamp, 1000);
    })();
</script>
