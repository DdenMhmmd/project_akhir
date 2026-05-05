<nav class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-brand">
            <img src="{{ asset('assets/images/sympus-logo.png') }}" alt="Sympus Admin" class="brand-logo">
            <span class="brand-text">SYMPUS</span>
            <img src="{{ asset('assets/images/sympus-logo.png') }}" alt="Sympus Admin" class="brand-logo-mini">
        </div>
    </div>

    <div class="sidebar-profile">
        <div class="profile-avatar">
            <img src="{{ asset('assets/images/faces/face1.jpg') }}" alt="Profile">
            <span class="avatar-status online"></span>
        </div>
        <div class="profile-details">
            <h6 class="profile-name">Administrator</h6>
        </div>
        <div class="profile-badge">3</div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-group">
            <div class="nav-group-title">MAIN MENU</div>
            <nav class="nav-menu">
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ Request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 9L12 3L21 9V20H15V14H9V20H3V9Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="nav-label">Dashboard</span>
                </a>
            </nav>
        </div>

        <div class="nav-group">
            <div class="nav-group-title">UNIT MANAGEMENT</div>
            <nav class="nav-menu">
                <a href="{{ route('admin.type.index') }}" class="nav-item">
                    <span class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7 8H4V5H7V8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 8H10V5H20V8Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M7 14H4V11H7V14Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 14H10V11H20V14Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M7 20H4V17H7V20Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="M20 20H10V17H20V20Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="nav-label">Types</span>
                </a>

                <a href="{{ route('admin.unit.index') }}" class="nav-item {{ request()->RouteIs('admin.unit.*') ? 'active' : '' }}">
                    <span class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3 10H21M7 15H11M7 18H11M6 21H18C19.1046 21 20 20.1046 20 19V5C20 3.89543 19.1046 3 18 3H6C4.89543 3 4 3.89543 4 5V19C4 20.1046 4.89543 21 6 21Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="nav-label">Units</span>
                </a>
            </nav>
        </div>

        <div class="nav-group">
            <div class="nav-group-title">FEEDBACK MANAGEMENT</div>
            <nav class="nav-menu">
                <a href="{{ route('admin.rating.index') }}" class="nav-item">
                    <span class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2L15.09 8.26L22 9.27L17 14.14L18.18 21.02L12 17.77L5.82 21.02L7 14.14L2 9.27L8.91 8.26L12 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <span class="nav-label">Ratings</span>
                </a>

                <a href="{{ route('admin.report.index') }}" class="nav-item">
                    <span class="nav-icon">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 9V14M12 17V17.5M5 3H19C20.1046 3 21 3.89543 21 5V19C21 20.1046 20.1046 21 19 21H5C3.89543 21 3 20.1046 3 19V5C3 3.89543 3.89543 3 5 3Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="nav-label">Reports</span>
                </a>
            </nav>
        </div>
    </div>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout w-100">
                <span class="material-icons">logout</span>
                <span>Sign Out</span>
            </button>
        </form>
    </div>
</nav>

<style>
.sidebar {
    width: 280px;
    height: 100vh;
    background: #ffffff;
    border-right: 1px solid #edf2f7;
    position: fixed;
    left: 0;
    top: 0;
    overflow-y: auto;
    transition: all 0.2s ease;
    z-index: 1000;
    display: flex;
    flex-direction: column;
}

.sidebar-header {
    padding: 24px 24px 20px 24px;
    border-bottom: 1px solid #edf2f7;
}

.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand-logo {
    height: 32px;
    width: auto;
    background: transparent;
}

.brand-text {
    font-size: 1.25rem;
    font-weight: 700;
    color: #a04100;
    letter-spacing: 1px;
}

.brand-logo-mini {
    display: none;
    height: 32px;
    width: auto;
}

.sidebar-profile {
    padding: 20px 24px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #edf2f7;
    position: relative;
}

.profile-avatar {
    position: relative;
    width: 44px;
    height: 44px;
    flex-shrink: 0;
}

.profile-avatar img {
    width: 100%;
    height: 100%;
    border-radius: 12px;
    object-fit: cover;
}

.avatar-status {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 10px;
    height: 10px;
    border-radius: 50%;
    border: 2px solid #ffffff;
}

.avatar-status.online {
    background: #10b981;
}

.avatar-status.offline {
    background: #94a3b8;
}

.avatar-status.busy {
    background: #ef4444;
}

.profile-details {
    flex: 1;
    min-width: 0;
}

.profile-name {
    font-size: 0.95rem;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 2px 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.profile-role {
    font-size: 0.75rem;
    color: #64748b;
    display: block;
}

.profile-badge {
    background: #ef4444;
    color: white;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 10px;
    min-width: 20px;
    text-align: center;
}

.sidebar-nav {
    flex: 1;
    padding: 24px 16px;
    overflow-y: auto;
}

.nav-group {
    margin-bottom: 24px;
}

.nav-group:last-child {
    margin-bottom: 0;
}

.nav-group-title {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    color: #94a3b8;
    margin-bottom: 12px;
    padding-left: 12px;
}

.nav-menu {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 10px;
    text-decoration: none;
    color: #64748b;
    transition: all 0.15s ease;
}

.nav-item:hover {
    background: #f8fafc;
    color: #38bdf8;
}

.nav-item.active {
    background: #e0f2fe;
    color: #0284c7;
}

.nav-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    flex-shrink: 0;
}

.nav-icon svg {
    width: 20px;
    height: 20px;
    stroke: currentColor;
    stroke-width: 1.5;
}

.nav-label {
    font-size: 0.9rem;
    font-weight: 500;
    line-height: 1.2;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar-footer {
    padding: 20px 16px;
    border-top: 1px solid #edf2f7;
    margin-top: auto;
}

.btn-logout {
    background: transparent;
    border: 1px solid #e2e8f0;
    color: #64748b;
    padding: 10px 16px;
    border-radius: 10px;
    width: 100%;
    display: flex;
    align-items: center;
    gap: 10px;
    cursor: pointer;
    transition: all 0.2s;
    font-weight: 500;
}

.btn-logout:hover {
    background: #fff0e6;
    border-color: #a04100;
    color: #a04100;
}

.btn-logout .material-icons {
    font-size: 20px;
}

.sidebar-footer .btn-logout.w-100 {
    width: 100%;
    justify-content: center;
}

/* Scrollbar Styling */
.sidebar::-webkit-scrollbar {
    width: 4px;
}

.sidebar::-webkit-scrollbar-track {
    background: #f1f5f9;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 4px;
}

.sidebar::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        box-shadow: none;
    }

    .sidebar.open {
        transform: translateX(0);
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.05);
    }

    .brand-text {
        display: none;
    }

    .brand-logo {
        display: none;
    }

    .brand-logo-mini {
        display: block;
    }
}

/* Collapsed State */
.sidebar.collapsed {
    width: 80px;
}

.sidebar.collapsed .brand-text {
    display: none;
}

.sidebar.collapsed .brand-logo {
    display: none;
}

.sidebar.collapsed .brand-logo-mini {
    display: block;
    margin: 0 auto;
}

.sidebar.collapsed .profile-details,
.sidebar.collapsed .profile-badge,
.sidebar.collapsed .nav-label,
.sidebar.collapsed .nav-group-title {
    display: none;
}

.sidebar.collapsed .nav-item {
    justify-content: center;
    padding: 12px;
}

.sidebar.collapsed .nav-icon {
    margin: 0;
}
</style>
