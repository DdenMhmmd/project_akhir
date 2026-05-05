<nav class="navbar">
    <div class="navbar-left">
        <button class="navbar-toggler" type="button" id="sidebarToggle">
            <span class="material-icons">menu</span>
        </button>

        <div class="navbar-search">
            <span class="material-icons search-icon">search</span>
            <input type="text" class="search-input" placeholder="Search...">
        </div>
    </div>

    <div class="navbar-right">
        <div class="navbar-item dropdown">
            <button class="dropdown-toggle" id="languageDropdown">
                <span class="material-icons">language</span>
                <span class="dropdown-label">English</span>
                <span class="material-icons dropdown-arrow">arrow_drop_down</span>
            </button>
            <div class="dropdown-menu">
                <a href="#" class="dropdown-item">French</a>
                <a href="#" class="dropdown-item">Spanish</a>
                <a href="#" class="dropdown-item">German</a>
            </div>
        </div>

        <div class="navbar-item dropdown">
            <button class="dropdown-toggle notification-btn" id="notificationDropdown">
                <span class="material-icons">notifications</span>
                <span class="notification-badge">7</span>
            </button>
            <div class="dropdown-menu dropdown-menu-lg">
                <div class="dropdown-header">
                    <span class="dropdown-header-title">Notifications</span>
                    <span class="badge">7 new</span>
                </div>
                <div class="dropdown-body">
                    <a href="#" class="dropdown-item">
                        <div class="item-icon bg-blue-light">
                            <span class="material-icons text-blue">comment</span>
                        </div>
                        <div class="item-content">
                            <div class="item-title">Dany Miles commented on your photo</div>
                            <div class="item-time">2 minutes ago</div>
                        </div>
                    </a>
                    <a href="#" class="dropdown-item">
                        <div class="item-icon bg-green-light">
                            <span class="material-icons text-green">person</span>
                        </div>
                        <div class="item-content">
                            <div class="item-title">James posted a photo on your wall</div>
                            <div class="item-time">15 minutes ago</div>
                        </div>
                    </a>
                    <a href="#" class="dropdown-item">
                        <div class="item-icon bg-yellow-light">
                            <span class="material-icons text-yellow">tag</span>
                        </div>
                        <div class="item-content">
                            <div class="item-title">Alex just mentioned you in his post</div>
                            <div class="item-time">1 hour ago</div>
                        </div>
                    </a>
                </div>
                <div class="dropdown-footer">
                    <a href="#">View all notifications</a>
                </div>
            </div>
        </div>

        <div class="navbar-item dropdown">
            <button class="dropdown-toggle profile-btn" id="profileDropdown">
                <img src="{{ asset('assets/images/faces/face1.jpg') }}" alt="Profile" class="profile-img">
                <div class="profile-info">
                    <span class="profile-name">{{ Auth::user()->name }}</span>
                    <span class="profile-role">Administrator</span>
                </div>
                <span class="material-icons dropdown-arrow">arrow_drop_down</span>
            </button>
            <div class="dropdown-menu dropdown-menu-right">
                <a href="{{ route('admin.profile.index') }}" class="dropdown-item">
                    <span class="material-icons">person</span>
                    My Profile
                </a>
                <a href="{{ route('admin.settings.index') }}" class="dropdown-item">
                    <span class="material-icons">settings</span>
                    Settings
                </a>
                <div class="dropdown-divider"></div>
                <form method="POST" action="{{ route('logout') }}" id="logout-form-navbar">
                    @csrf
                    <button type="submit" class="dropdown-item text-danger" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">
                        <span class="material-icons text-danger">logout</span>
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<style>
.navbar {
    height: 70px;
    background: #ffffff;
    padding: 0 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #e2e8f0;
    position: sticky;
    top: 0;
    z-index: 99;
    width: 100%;
}

.navbar-left {
    display: flex;
    align-items: center;
    gap: 24px;
}

.navbar-toggler {
    width: 40px;
    height: 40px;
    background: transparent;
    border: none;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    color: #64748b;
    transition: all 0.2s ease;
}

.navbar-toggler:hover {
    background: #fff0e6;
    color: #a04100;
}

.navbar-toggler .material-icons {
    font-size: 22px;
}

.navbar-search {
    position: relative;
    width: 300px;
}

.search-icon {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 18px;
}

.search-input {
    width: 100%;
    height: 42px;
    padding: 0 16px 0 42px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.9rem;
    color: #0f172a;
    background: #ffffff;
    transition: all 0.2s ease;
}

.search-input::placeholder {
    color: #94a3b8;
}

.search-input:focus {
    outline: none;
    border-color: #ff6b00;
    box-shadow: 0 0 0 3px rgba(255,107,0,0.1);
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 4px;
}

.navbar-item {
    position: relative;
}

.dropdown-toggle {
    background: transparent;
    border: none;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 10px;
    cursor: pointer;
    color: #64748b;
    font-size: 0.9rem;
    transition: all 0.2s ease;
}

.dropdown-toggle:hover {
    background: #fff0e6;
    color: #a04100;
}

.dropdown-toggle .material-icons {
    font-size: 20px;
}

.dropdown-arrow {
    font-size: 18px;
}

.dropdown-label {
    font-weight: 500;
}

.notification-btn {
    position: relative;
    padding: 8px;
}

.notification-badge {
    position: absolute;
    top: 4px;
    right: 4px;
    background: #ef4444;
    color: white;
    font-size: 0.6rem;
    font-weight: 600;
    padding: 2px 5px;
    border-radius: 12px;
    min-width: 16px;
    text-align: center;
}

.profile-btn {
    padding: 4px 8px 4px 4px;
    background: #f8fafc;
    border-radius: 40px;
}

.profile-img {
    width: 32px;
    height: 32px;
    border-radius: 32px;
    object-fit: cover;
}

.profile-info {
    display: none;
    text-align: left;
    line-height: 1.2;
}

@media (min-width: 768px) {
    .profile-info {
        display: block;
    }

    .profile-name {
        display: block;
        font-weight: 600;
        color: #0f172a;
        font-size: 0.9rem;
    }

    .profile-role {
        display: block;
        font-size: 0.7rem;
        color: #64748b;
    }
}

.dropdown-menu {
    position: absolute;
    top: calc(100% + 8px);
    right: 0;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    border: 1px solid #e2e8f0;
    min-width: 220px;
    display: none;
    overflow: hidden;
    z-index: 1000;
}

.dropdown-menu.show {
    display: block;
}

.dropdown-menu-lg {
    min-width: 300px;
}

.dropdown-header {
    padding: 16px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.dropdown-header-title {
    font-weight: 600;
    color: #0f172a;
    font-size: 0.95rem;
}

.dropdown-header .badge {
    background: #fff0e6;
    color: #a04100;
    padding: 4px 8px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 500;
}

.dropdown-body {
    max-height: 300px;
    overflow-y: auto;
}

.dropdown-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    text-decoration: none;
    color: #0f172a;
    transition: all 0.2s ease;
    border-bottom: 1px solid #f1f5f9;
}

.dropdown-item:last-child {
    border-bottom: none;
}

.dropdown-item:hover {
    background: #fff0e6;
    color: #a04100;
}

.dropdown-item .material-icons {
    font-size: 18px;
    color: #64748b;
}

.dropdown-item:hover .material-icons {
    color: #a04100;
}

.item-icon {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.item-icon .material-icons {
    font-size: 18px;
}

.bg-blue-light {
    background: #e0f2fe;
}

.bg-green-light {
    background: #f0fdf4;
}

.bg-yellow-light {
    background: #fffbeb;
}

.text-blue {
    color: #38bdf8;
}

.text-green {
    color: #10b981;
}

.text-yellow {
    color: #f59e0b;
}

.text-danger {
    color: #ef4444;
}

.item-content {
    flex: 1;
}

.item-title {
    font-size: 0.85rem;
    font-weight: 500;
    color: #0f172a;
    margin-bottom: 4px;
}

.item-time {
    font-size: 0.7rem;
    color: #64748b;
}

.dropdown-footer {
    padding: 12px 16px;
    border-top: 1px solid #e2e8f0;
    text-align: center;
}

.dropdown-footer a {
    color: #a04100;
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
}

.dropdown-footer a:hover {
    color: #ff6b00;
}

.dropdown-divider {
    height: 1px;
    background: #e2e8f0;
    margin: 8px 0;
}

@media (max-width: 768px) {
    .navbar {
        padding: 0 16px;
    }

    .navbar-search {
        width: 200px;
    }

    .dropdown-label {
        display: none;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('open');
        });
    }

    const dropdowns = document.querySelectorAll('.dropdown-toggle');
    dropdowns.forEach(dropdown => {
        dropdown.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const menu = this.nextElementSibling;

            document.querySelectorAll('.dropdown-menu.show').forEach(m => {
                if (m !== menu) m.classList.remove('show');
            });

            menu.classList.toggle('show');
        });
    });

    document.addEventListener('click', function() {
        document.querySelectorAll('.dropdown-menu.show').forEach(menu => {
            menu.classList.remove('show');
        });
    });
});
</script>
