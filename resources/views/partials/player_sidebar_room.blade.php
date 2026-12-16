<aside id="sidebar" class="expand">
    <div class="d-flex">

        <div class="d-flex header-container">
            <button class="toggle-btn" type="button">
                <i class="lni lni-grid-alt"></i>
            </button>
            <div class="sidebar-logo">
                <a class="player-room-brand" href="/homePlayer" aria-label="BLC Delivery Player Dashboard">
                    <span class="player-room-brand-icon" aria-hidden="true">
                        <svg viewBox="0 0 64 48"><path d="M4 8h34a4 4 0 0 1 4 4v4h9l9 10v12a3 3 0 0 1-3 3h-4a8 8 0 0 1-16 0H26a8 8 0 0 1-16 0H7a3 3 0 0 1-3-3V8Zm38 12v10h13v-2l-7-8h-6ZM18 44a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm27 0a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/><path d="M10 15h22v4H10zm0 8h17v4H10z" class="player-room-brand-mark"/></svg>
                    </span>
                    <span class="player-room-brand-copy"><strong>BLC Delivery</strong><small>PLAYER DASHBOARD</small></span>
                </a>
            </div>
        </div>

    </div>

    <style>
        .player-room-brand { display:flex; align-items:center; gap:.6rem; text-decoration:none; }
        .player-room-brand-icon { display:grid; place-items:center; width:2.35rem; height:2.35rem; flex:none; color:#60a5fa; filter:drop-shadow(0 0 7px rgba(34,211,238,.25)); transform:rotate(-8deg); transition:transform .2s ease; }
        .player-room-brand:hover .player-room-brand-icon { transform:rotate(-8deg) translateY(-2px) scale(1.06); }
        .player-room-brand-icon svg { display:block; width:100%; height:100%; fill:currentColor; }
        .player-room-brand-mark { fill:#22d3ee; }
        .player-room-brand-copy { display:flex; flex-direction:column; line-height:1.1; }
        .player-room-brand-copy strong { background:linear-gradient(90deg,#60a5fa,#67e8f9,#3b82f6); -webkit-background-clip:text; background-clip:text; color:transparent; font-size:1.05rem; font-weight:800; letter-spacing:-.03em; }
        .player-room-brand-copy small { margin-top:.22rem; color:#94a3b8; font-size:.52rem; font-weight:700; letter-spacing:.13em; }
        #sidebar:not(.expand) .player-room-brand { display:flex !important; justify-content:center; }
        #sidebar:not(.expand) .player-room-brand-icon { display:grid !important; }
        #sidebar:not(.expand) .player-room-brand-icon svg,
        #sidebar:not(.expand) .player-room-brand-icon path { display:block !important; }
        #sidebar:not(.expand) .player-room-brand-copy { display:none !important; }
    </style>

    @include('partials.sidebar_timestamp')

    <div class="player-profile-container">
        <div class="player-profile">
            <div class="profile-item">
                <i class="bi bi-calendar"></i>
                <div>
                    <span class="label">Current Day</span>
                    <span class="value">Day {{ $room->recent_day }}</span>
                </div>
            </div>
            <div class="profile-item">
                <i class="bi bi-person"></i>
                <div>
                    <span class="label">Username</span>
                    <span class="value">{{ $player->player_username }}</span>
                </div>
            </div>
            <div class="profile-item">
                <i class="bi bi-cash-stack"></i>
                <div>
                    <span class="label">Cash</span>
                    <span class="value" id="sidebar_revenue">Rp {{ number_format($player->revenue, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <ul class="sidebar-nav">
        <!-- Information Group -->
        <li class="sidebar-header">Information</li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}"
                class="sidebar-link {{ Request::is('playerLobby/'.$room->room_id) ? 'active' : '' }}">
                <i class="bi bi-door-closed"></i>
                <span>Room Profile</span>
            </a>
        </li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}/calendar"
                class="sidebar-link {{ Request::is('playerLobby/'.$room->room_id.'/calendar') ? 'active' : '' }}">
                <i class="bi bi-calendar"></i>
                <span>Calendar</span>
            </a>
        </li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}/marketIntelligence"
                class="sidebar-link {{ Request::is('playerLobby/'.$room->room_id.'/marketIntelligence') ? 'active' : '' }}">
                <i class="bi bi-book"></i>
                <span>Market Intelligence</span>
            </a>
        </li>

        <!-- Finance Group -->
        <li class="sidebar-header">Finance</li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}/payingOffDebt"
                class="sidebar-link {{ $room->status == 1 ? 'able' : 'disabled' }} 
               {{ Request::is('playerLobby/'.$room->room_id.'/payingOffDebt') ? 'active' : '' }}">
                <i class="bi bi-file-text"></i>
                <span>Paying off Debt</span>
            </a>
        </li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}/listOfDemands"
                class="sidebar-link {{ $room->status == 1 ? 'able' : 'disabled' }} 
               {{ Request::is('playerLobby/'.$room->room_id.'/listOfDemands') ? 'active' : '' }}">
                <i class="bi bi-file-text"></i>
                <span>Demands</span>
            </a>
        </li>

        <!-- Production Warehouse Group -->
        <li class="sidebar-header">Production Warehouse</li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}/playerProfile"
                class="sidebar-link {{ $room->status == 1 ? 'able' : 'disabled' }}
               {{ Request::is('playerLobby/'.$room->room_id.'/playerProfile') ? 'active' : '' }}">
                <i class="bi bi-box"></i>
                <span>Financial & Inventory</span>
            </a>
        </li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}/warehouseMachine"
                class="sidebar-link {{ $room->status == 1 ? 'able' : 'disabled' }}
               {{ Request::is('playerLobby/'.$room->room_id.'/warehouseMachine') ? 'active' : '' }}">
                <i class="bi bi-cart"></i>
                <span>Purchase</span>
            </a>
        </li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}/production" class="sidebar-link {{ $room->status == 1 ? 'able' : 'disabled' }}
            {{ Request::is('playerLobby/'.$room->room_id.'/production') ? 'active' : '' }}">
                <i class="bi bi-hammer"></i>
                <span>Production</span>
            </a>
        </li>

        <li class="sidebar-header">History</li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}/deliveredDemand" class="sidebar-link
            {{ Request::is('playerLobby/'.$room->room_id.'/deliveredDemand') ? 'active' : '' }}">
                <i class="bi bi-journal-text"></i>
                <span>Delivered Demand</span>
            </a>
        </li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}/purchasedRawItems" class="sidebar-link 
            {{ Request::is('playerLobby/'.$room->room_id.'/purchasedRawItems') ? 'active' : '' }}">
                <i class="bi bi-list-nested"></i>
                <span>Purchased Raw Item</span>
            </a>
        </li>
        <li class="sidebar-item sidebar-subitem">
            <a href="/playerLobby/{{ $room->room_id }}/transactionReceipt" class="sidebar-link
            {{ Request::is('playerLobby/'.$room->room_id.'/transactionReceipt') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Transaction Receipt</span>
            </a>
        </li>
    </ul>

    <div class="sidebar-footer">
        <a href="/logoutPlayer" class="sidebar-link">
            <i class="lni lni-exit"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>
