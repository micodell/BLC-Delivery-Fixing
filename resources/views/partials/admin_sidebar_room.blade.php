<aside id="sidebar" class="expand">
    <div class="d-flex" id="title">
        <button class="toggle-btn" type="button">
            <i class="lni lni-grid-alt mt-2"></i>
        </button>
        <div class="sidebar-logo">
            <a href="/manageRoom" class="admin-room-brand" aria-label="BLC Delivery Admin Dashboard">
                <span class="admin-room-brand-icon" aria-hidden="true"><svg viewBox="0 0 48 48"><path d="M24 3 5 13.5v21L24 45l19-10.5v-21L24 3Zm0 4.6 12.9 7.1L24 21.8l-12.9-7.1L24 7.6ZM9 18l13 7.1v14L9 32V18Zm17 21.1v-14L39 18v14L26 39.1Z"/><path d="M21.5 17.2 26 19.7v6.1l-4.5-2.5z" class="admin-room-brand-mark"/></svg></span>
                <span class="admin-room-brand-copy"><strong>BLC Delivery</strong><small>ADMIN DASHBOARD</small></span>
            </a>
        </div>
    </div>
    <style>
        .admin-room-brand { display:flex; align-items:center; gap:.6rem; margin-top:.25rem; text-decoration:none; }
        .admin-room-brand-icon { display:grid; place-items:center; width:2.3rem; height:2.3rem; flex:none; color:#60a5fa; filter:drop-shadow(0 0 7px rgba(34,211,238,.25)); transition:transform .2s ease; }
        .admin-room-brand:hover .admin-room-brand-icon { transform:translateY(-2px) scale(1.06); }
        .admin-room-brand-icon svg { display:block; width:100%; height:100%; fill:currentColor; }
        .admin-room-brand-mark { fill:#22d3ee; }
        .admin-room-brand-copy { display:flex; flex-direction:column; line-height:1.1; }
        .admin-room-brand-copy strong { background:linear-gradient(90deg,#60a5fa,#67e8f9,#3b82f6); -webkit-background-clip:text; background-clip:text; color:transparent; font-size:1.05rem; font-weight:800; letter-spacing:-.03em; }
        .admin-room-brand-copy small { margin-top:.2rem; color:#94a3b8; font-size:.52rem; font-weight:700; letter-spacing:.13em; }
    </style>
    @include('partials.sidebar_timestamp', ['theme' => 'dark'])
    <ul class="sidebar-nav">
        <li class="sidebar-item">
            <a href="/lobby/{{ $room->room_id }}" class="sidebar-link">
                <i class="lni lni-user"></i>
                <span>Manage Player</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="/lobby/{{ $room->room_id }}/settingPinjaman" class="sidebar-link">
                <i class="bi bi-credit-card"></i>
                <span>Loan</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="#" class="sidebar-link has-dropdown">
                <i class="lni lni-protection"></i>
                <span>Delivery</span>
            </a>
            <ul id="auth" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
                <li class="sidebar-item">
                    <a href="/lobby/{{ $room->room_id }}/settingPengirimanLCL" class="sidebar-link" style="text-align: center"><i class="bi bi-water"></i>Less Container Load</a>
                </li>
                <li class="sidebar-item">
                    <a href="/lobby/{{ $room->room_id }}/settingPengirimanFCL" class="sidebar-link" style="text-align: center"><i class="bi bi-box-fill"></i>Full Container Load</a>
                </li>
                <li class="sidebar-item">
                    <a href="/lobby/{{ $room->room_id }}/settingPengirimanUdara" class="sidebar-link" style="text-align: center"><i class="bi bi-airplane-engines"></i>Air Delivery</a>
                </li>
            </ul>
        </li>

        <li class="sidebar-item">
            <a href="/lobby/{{ $room->room_id }}/settingBahanBaku" class="sidebar-link">
                <i class="bi bi-capsule"></i>
                <span>Raw Items</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="/lobby/{{ $room->room_id }}/demandInformation" class="sidebar-link">
                <i class="bi bi-box-seam"></i>
                <span>Demand Information</span>
            </a>
        </li>
    
        <li class="sidebar-item">
            <a href="/lobby/{{ $room->room_id }}/player_transaction" class="sidebar-link">
                <i class="bi bi-receipt"></i>
                <span>Player Transaction</span>
            </a>
        </li>
        
        <li class="sidebar-item">
            <a href="/lobby/{{ $room->room_id }}/playerScore" class="sidebar-link">
                <i class="lni lni-cog"></i>
                <span>Result</span>
            </a>
        </li>
    </ul>
    <div class="sidebar-footer">
        <a href="/manageRoom" class="sidebar-link">
            <i class="lni lni-exit"></i>
            <span>Exit Room</span>
        </a>
    </div>
</aside>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    
    // Get current path
    const currentPath = window.location.pathname;

    sidebarLinks.forEach(link => {
        // Remove any existing active class
        link.classList.remove('active');
        
        // Add active class if href matches current path
        if (link.getAttribute('href') === currentPath) {
            link.classList.add('active');
        }

        // Add click handler
        link.addEventListener('click', function(e) {
            // Skip for dropdown toggles
            if (this.classList.contains('has-dropdown')) {
                return;
            }
            
            // Remove active class from all links
            sidebarLinks.forEach(l => l.classList.remove('active'));
            
            // Add active class to clicked link
            this.classList.add('active');
            
            // Store active state in localStorage
            localStorage.setItem('activeLink', this.getAttribute('href'));
        });
    });

    // Restore active state from localStorage
    const storedActiveLink = localStorage.getItem('activeLink');
    if (storedActiveLink) {
        const activeLink = document.querySelector(`a[href="${storedActiveLink}"]`);
        if (activeLink) {
            activeLink.classList.add('active');
        }
    }
});
</script>
