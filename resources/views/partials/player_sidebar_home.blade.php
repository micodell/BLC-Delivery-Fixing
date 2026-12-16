<aside id="sidebar">
    {{-- Logo Section --}}
    <div class="sidebar-logo">
        <button class="toggle-btn" type="button" aria-label="Toggle Sidebar">
            <i class="bi bi-chevron-left"></i>
        </button>
        <a href="/" class="delivery-brand" aria-label="BLC Delivery Player Dashboard">
            <span class="delivery-brand-icon" aria-hidden="true">
                <svg viewBox="0 0 64 48" role="img"><path d="M4 8h34a4 4 0 0 1 4 4v4h9l9 10v12a3 3 0 0 1-3 3h-4a8 8 0 0 1-16 0H26a8 8 0 0 1-16 0H7a3 3 0 0 1-3-3V8Zm38 12v10h13v-2l-7-8h-6ZM18 44a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm27 0a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/><path d="M10 15h22v4H10zm0 8h17v4H10z" class="delivery-brand-mark"/></svg>
            </span>
            <span class="delivery-brand-copy"><strong>BLC Delivery</strong><small>PLAYER DASHBOARD</small></span>
        </a>
        <style>
            #sidebar .sidebar-logo { display:flex; align-items:center; gap:.55rem; min-height:4.8rem; margin:0; padding:.65rem .75rem; border-bottom:1px solid rgba(148,163,184,.18); }
            #sidebar .sidebar-logo .delivery-brand { display:flex; align-items:center; gap:.65rem; min-width:0; text-decoration:none; }
            #sidebar .delivery-brand-icon { display:grid; place-items:center; width:2.6rem; height:2.6rem; flex:none; color:#60a5fa; filter:drop-shadow(0 0 7px rgba(34,211,238,.28)); transform:rotate(-8deg); transition:transform .25s ease; }
            #sidebar .delivery-brand:hover .delivery-brand-icon { transform:rotate(-8deg) translateY(-2px) scale(1.06); }
            #sidebar .delivery-brand-icon svg { display:block; width:100%; height:100%; fill:currentColor; }
            #sidebar .delivery-brand-icon .delivery-brand-mark { fill:#22d3ee; }
            #sidebar .delivery-brand-copy { display:flex; flex-direction:column; line-height:1.1; }
            #sidebar .delivery-brand-copy strong { font-size:1.18rem; font-weight:800; letter-spacing:-.03em; background:linear-gradient(90deg,#60a5fa,#67e8f9,#3b82f6); -webkit-background-clip:text; background-clip:text; color:transparent; }
            #sidebar .delivery-brand-copy small { margin-top:.25rem; color:#cbd5e1; font-size:.58rem; font-weight:700; letter-spacing:.15em; }
            #sidebar:not(.expand) .sidebar-logo { display:flex !important; flex-direction:column; justify-content:center; gap:.15rem; width:70px; min-height:6rem; padding:.4rem 0; }
            #sidebar:not(.expand) .sidebar-logo .toggle-btn { display:flex !important; justify-content:center; width:42px; min-height:38px; padding:.45rem; }
            #sidebar:not(.expand) .sidebar-logo .delivery-brand { display:flex !important; justify-content:center; width:36px; height:36px; }
            #sidebar:not(.expand) .delivery-brand-icon { display:grid !important; width:30px; height:30px; }
            #sidebar:not(.expand) .delivery-brand-icon svg,
            #sidebar:not(.expand) .delivery-brand-icon path { display:block !important; }
            #sidebar:not(.expand) .delivery-brand-copy { display:none !important; }
        </style>
    </div>

    @include('partials.sidebar_timestamp')

    {{-- Player Profile Section --}}
    <div class="player-profile">
        <div class="profile-info">
            <i class="bi bi-calendar"></i>
            <p>{{ $room->recent_day }}</p>
        </div>
        <div class="profile-info">
            <i class="bi bi-person"></i>
            <p>{{ $player->player_username }}</p>
        </div>
        <div class="profile-info">
            <i class="bi bi-cash-stack"></i>
            <p>{{ $player->revenue }}</p>
        </div>
    </div>

    {{-- Navigation Menu --}}
    <ul class="sidebar-nav">
        <li class="sidebar-item">
            <a href="/player-lobby/{{ $room->room_id }}" 
               class="sidebar-link {{ Request::is('player-lobby/'.$room->room_id) ? 'active' : '' }}">
                <i class="bi bi-door-closed"></i>
                <span>Room Profile</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="/player-lobby/{{ $room->room_id }}/calendar" 
               class="sidebar-link {{ Request::is('player-lobby/'.$room->room_id.'/calendar') ? 'active' : '' }}">
                <i class="bi bi-calendar"></i>
                <span>Calendar</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="/player-lobby/{{ $room->room_id }}/playerProfile" 
               class="sidebar-link {{ $room->status == 1 ? 'able' : 'disabled' }} 
                              {{ Request::is('player-lobby/'.$room->room_id.'/playerProfile') ? 'active' : '' }}">
                <i class="bi bi-box"></i>
                <span>Financial & Inventory</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="/player-lobby/{{ $room->room_id }}/warehouseMachine" 
               class="sidebar-link {{ $room->status == 1 ? 'able' : 'disabled' }} 
                              {{ Request::is('player-lobby/'.$room->room_id.'/warehouseMachine') ? 'active' : '' }}">
                <i class="bi bi-cart"></i>
                <span>Purchasing</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="/player-lobby/{{ $room->room_id }}/production" 
               class="sidebar-link {{ ($room->status == 1 && $player->produce == 1) ? 'able' : 'disabled' }} 
                              {{ Request::is('player-lobby/'.$room->room_id.'/production') ? 'active' : '' }}">
                <i class="bi bi-hammer"></i>
                <span>Production</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="/player-lobby/{{ $room->room_id }}/marketIntelligence" 
               class="sidebar-link {{ Request::is('player-lobby/'.$room->room_id.'/marketIntelligence') ? 'active' : '' }}">
                <i class="bi bi-book"></i>
                <span>Market Intelligence</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="/player-lobby/{{ $room->room_id }}/listOfDemands" 
               class="sidebar-link {{ $room->status == 1 ? 'able' : 'disabled' }} 
                              {{ Request::is('player-lobby/'.$room->room_id.'/listOfDemands') ? 'active' : '' }}">
                <i class="bi bi-file-text"></i>
                <span>Demands</span>
            </a>
        </li>

        <li class="sidebar-item">
            <a href="/player-lobby/{{ $room->room_id }}/payingOffDebt" 
               class="sidebar-link {{ $room->status == 1 ? 'able' : 'disabled' }} 
                              {{ Request::is('player-lobby/'.$room->room_id.'/payingOffDebt') ? 'active' : '' }}">
                <i class="bi bi-credit-card"></i>
                <span>Paying off Debt</span>
            </a>
        </li>
    </ul>
</aside>

<script>
    document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.querySelector('.toggle-btn');
    const main = document.querySelector('.main');
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    let overlay;

    // Create overlay for mobile
    function createOverlay() {
        if (!overlay) {
            overlay = document.createElement('div');
            overlay.className = 'sidebar-overlay';
            document.body.appendChild(overlay);

            overlay.addEventListener('click', () => {
                closeSidebar();
            });
        }
    }

    // Open sidebar function
    function openSidebar() {
        sidebar.classList.add('expand');
        if (window.innerWidth <= 768) {
            overlay.style.display = 'block';
            setTimeout(() => {
                overlay.style.opacity = '1';
            }, 10);
        }
    }

    // Close sidebar function
    function closeSidebar() {
        sidebar.classList.remove('expand');
        if (overlay) {
            overlay.style.opacity = '0';
            setTimeout(() => {
                overlay.style.display = 'none';
            }, 300);
        }
    }

    // Toggle sidebar with animation
    toggleBtn.addEventListener('click', (e) => {
        e.preventDefault();
        
        // Add click effect to button
        toggleBtn.style.transform = 'scale(0.95)';
        setTimeout(() => {
            toggleBtn.style.transform = 'scale(1)';
        }, 150);

        if (sidebar.classList.contains('expand')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    // Handle window resize
    function handleResize() {
        if (window.innerWidth <= 768) {
            createOverlay();
            main.style.marginLeft = '0';
        } else {
            if (overlay) {
                overlay.remove();
                overlay = null;
            }
            main.style.marginLeft = sidebar.classList.contains('expand') ? 
                'var(--sidebar-width)' : 'var(--collapsed-width)';
        }
    }

    // Add animation to menu items
    sidebarLinks.forEach((link, index) => {
        link.style.transitionDelay = `${index * 0.05}s`;
        
        // Remove transition delay after animation
        setTimeout(() => {
            link.style.transitionDelay = '0s';
        }, 500);
        
        if (link.getAttribute('href') === window.location.pathname) {
            link.classList.add('active');
        }
    });

    // Handle hover effects for collapsed state
    if (!sidebar.classList.contains('expand')) {
        sidebarLinks.forEach(link => {
            link.addEventListener('mouseenter', function() {
                const tooltip = document.createElement('div');
                tooltip.className = 'sidebar-tooltip';
                tooltip.textContent = this.querySelector('span').textContent;
                tooltip.style.cssText = `
                    position: fixed;
                    background: var(--sidebar-bg);
                    color: white;
                    padding: 5px 10px;
                    border-radius: 4px;
                    font-size: 12px;
                    z-index: 1001;
                    pointer-events: none;
                `;
                document.body.appendChild(tooltip);
                
                const linkRect = this.getBoundingClientRect();
                tooltip.style.top = linkRect.top + (linkRect.height - tooltip.offsetHeight) / 2 + 'px';
                tooltip.style.left = linkRect.right + 10 + 'px';
                
                this.addEventListener('mouseleave', () => tooltip.remove());
            });
        });
    }

    // Initialize
    handleResize();
    window.addEventListener('resize', handleResize);

    // Save and restore sidebar state
    function saveSidebarState() {
        localStorage.setItem('sidebarExpanded', sidebar.classList.contains('expand'));
    }

    function restoreSidebarState() {
        if (localStorage.getItem('sidebarExpanded') === 'true') {
            sidebar.classList.add('expand');
        }
    }

    toggleBtn.addEventListener('click', saveSidebarState);
    
    // Restore state with animation
    setTimeout(restoreSidebarState, 100);
});
</script>
