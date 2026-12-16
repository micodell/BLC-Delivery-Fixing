<aside id="sidebar" class="expand">
    <!-- Sidebar Header -->
    <div class="d-flex" id="title">
        <button class="toggle-btn" type="button">
            <i class="lni lni-grid-alt mt-2"></i>
        </button>
        <div class="sidebar-logo">
            <a href="#" class="delivery-brand mt-2" aria-label="BLC Delivery Admin Dashboard">
                <span class="delivery-brand-icon" aria-hidden="true"><svg viewBox="0 0 64 48"><path d="M4 8h34a4 4 0 0 1 4 4v4h9l9 10v12a3 3 0 0 1-3 3h-4a8 8 0 0 1-16 0H26a8 8 0 0 1-16 0H7a3 3 0 0 1-3-3V8Zm38 12v10h13v-2l-7-8h-6ZM18 44a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm27 0a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z"/><path d="M10 15h22v4H10zm0 8h17v4H10z" class="delivery-brand-mark"/></svg></span>
                <span class="delivery-brand-copy"><strong>BLC Delivery</strong><small>ADMIN DASHBOARD</small></span>
            </a>
            <style>
                .sidebar-logo .delivery-brand { display:flex; align-items:center; gap:.65rem; text-decoration:none; }
                .delivery-brand-icon { display:grid; place-items:center; width:2.5rem; height:2.5rem; flex:none; color:#60a5fa; filter:drop-shadow(0 0 7px rgba(34,211,238,.28)); transition:transform .25s ease; }
                .delivery-brand:hover .delivery-brand-icon { transform:translateY(-2px) scale(1.06); }
                .delivery-brand-icon svg { width:100%; fill:currentColor; }
                .delivery-brand-icon .delivery-brand-mark { fill:#22d3ee; }
                .delivery-brand-copy { display:flex; flex-direction:column; line-height:1.1; }
                .delivery-brand-copy strong { font-size:1.12rem; font-weight:800; letter-spacing:-.03em; background:linear-gradient(90deg,#60a5fa,#67e8f9,#3b82f6); -webkit-background-clip:text; background-clip:text; color:transparent; }
                .delivery-brand-copy small { margin-top:.25rem; color:#9ca3af; font-size:.56rem; font-weight:700; letter-spacing:.15em; }
                #sidebar:not(.expand) .delivery-brand-copy { display:none; }
            </style>
        </div>
    </div>

    @include('partials.sidebar_timestamp')

    <!-- Admin Profile Section with transition -->
    <!-- Admin Profile Section -->
    <div class="sidebar-profile">
        <div class="profile-wrapper">
            <div class="profile-image">
                <i class="lni lni-user"></i>
            </div>
            <div class="profile-info">
                <h6 class="admin-name">{{ $administrator->admin_username }}</h6>
                <span class="admin-role {{ $administrator->super_admin == 1 ? 'super-admin' : 'regular-admin' }}">
                    @if($administrator->super_admin == 1)
                    Super Administrator
                    @else
                    Administrator
                    @endif
                </span>
            </div>
        </div>
    </div>

    <!-- Navigation Menu -->
    <ul class="sidebar-nav">
        <li class="sidebar-item">
            <a href="/manageAdmin" class="sidebar-link">
                <i class="lni lni-user"></i>
                <span>Manage Admin</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="/manageAccount" class="sidebar-link">
                <i class="lni lni-user"></i>
                <span>Manage Account</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="/manageRoom" class="sidebar-link">
                <i class="lni lni-agenda"></i>
                <span>Manage Room</span>
            </a>
        </li>
        <li class="sidebar-item">
            <a href="/manageData" class="sidebar-link">
                <i class="lni lni-agenda"></i>
                <span>Manage Data</span>
            </a>
        </li>
    </ul>

    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <a href="/logoutAdmin" class="sidebar-link">
            <i class="lni lni-exit"></i>
            <span>Logout</span>
        </a>
    </div>
</aside>
