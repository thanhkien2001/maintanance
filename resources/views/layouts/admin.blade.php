<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ALMUS Tech - Hệ thống Quản trị')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --secondary: #64748b;
            --sidebar-bg: #0f172a;
            --bg-body: #f8fafc;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --white: #ffffff;
            --card-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-body);
            color: var(--text-main);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--sidebar-bg);
            color: white;
            padding: 1.5rem 1rem;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s ease;
        }

        /* Toast Styles */
        #toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            pointer-events: none;
        }

        .toast-item {
            background: white;
            border-left: 5px solid var(--primary);
            padding: 16px 20px;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1), 0 10px 10px -5px rgba(0,0,0,0.04);
            width: 350px;
            pointer-events: auto;
            cursor: pointer;
            animation: toastIn 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .toast-item:hover {
            transform: translateY(-3px);
            box-shadow: 0 25px 30px -5px rgba(0,0,0,0.15);
        }

        @keyframes toastIn {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .toast-title { font-weight: 700; color: var(--sidebar-bg); margin-bottom: 4px; display: flex; align-items: center; gap: 8px; }
        .toast-msg { font-size: 0.9rem; color: var(--text-muted); line-height: 1.4; }
        .toast-icon { color: var(--primary); }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 2.5rem;
            padding: 0 0.5rem;
            color: var(--primary);
        }

        .brand span {
            color: white;
        }

        .nav-group {
            margin-bottom: 1.5rem;
        }

        .nav-label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--secondary);
            margin-bottom: 0.75rem;
            padding: 0 0.5rem;
            font-weight: 600;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #cbd5e1;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.2s;
            margin-bottom: 4px;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: white;
        }

        .nav-link.active {
            background-color: var(--primary);
            color: white;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .nav-link i {
            width: 20px;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            flex: 1;
            padding: 2rem;
            width: calc(100% - var(--sidebar-width));
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-title h1 {
            font-size: 1.75rem;
            font-weight: 700;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--white);
            padding: 8px 16px;
            border-radius: 99px;
            box-shadow: var(--card-shadow);
        }

        .user-profile img {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
        }

        /* Helpers */
        .card {
            background: var(--white);
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            margin-bottom: 1.5rem;
        }
        
        button, .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            text-align: center;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        /* Table Style */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 12px;
            background: #f1f5f9;
            font-weight: 600;
            border-bottom: 2px solid #e2e8f0;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        tr:hover {
            background: #f8fafc;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 99px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .badge-success { background: #dcfce7; color: #166534; }
        .badge-info { background: #e0f2fe; color: #075985; }
        .badge-warning { background: #fef9c3; color: #854d0e; }
        .badge-danger { background: #fee2e2; color: #991b1b; }

        /* Pagination Fix */
        nav[role="navigation"] {
            margin-top: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        nav[role="navigation"] .flex.justify-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 1rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        nav[role="navigation"] .hidden.sm\:flex-1 {
            display: flex !important;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            gap: 20px;
        }

        .pagination-info {
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .pagination-links {
            display: flex;
            gap: 5px;
        }

        nav[role="navigation"] a, nav[role="navigation"] span {
            padding: 8px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-main);
            font-size: 0.9rem;
            background: white;
            transition: all 0.2s;
            min-width: 40px;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        nav[role="navigation"] a:hover {
            background: #f1f5f9;
            border-color: var(--primary);
            color: var(--primary);
        }

        nav[role="navigation"] span[aria-current="page"] {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            font-weight: 700;
        }

        nav[role="navigation"] .cursor-default {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Simplified mobile view override */
        @media (max-width: 600px) {
            nav[role="navigation"] .flex.justify-between:first-child {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            .sidebar .brand span, .nav-label, .nav-link span {
                display: none;
            }
            .main-wrapper {
                margin-left: 70px;
                width: calc(100% - 70px);
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <aside class="sidebar">
        <div class="brand">
            <i class="fas fa-microchip"></i>
            <span>ALMUS <span>Tech</span></span>
        </div>

        <nav>
            @if(Auth::user()->isAdmin() || Auth::user()->isManager())
            <div class="nav-group">
                <div class="nav-label">Chính</div>
                <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i>
                    <span>Tổng quan</span>
                </a>
                <a href="{{ route('admin.reports') }}" class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                    <i class="fas fa-file-contract"></i>
                    <span>Báo cáo & Thống kê</span>
                </a>
            </div>

            <div class="nav-group">
                <div class="nav-label">Quản lý hệ thống</div>
                <a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i>
                    <span>Tài khoản nhân viên</span>
                </a>
                <a href="{{ route('admin.categories.index') }}" class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                    <i class="fas fa-list"></i>
                    <span>Danh mục thiết bị</span>
                </a>
                <a href="{{ route('admin.parts.index') }}" class="nav-link {{ request()->routeIs('admin.parts.*') ? 'active' : '' }}">
                    <i class="fas fa-box-open"></i>
                    <span>Kho linh kiện</span>
                </a>
                <a href="{{ route('admin.suppliers.index') }}" class="nav-link {{ request()->routeIs('admin.suppliers.*') ? 'active' : '' }}">
                    <i class="fas fa-shipping-fast"></i>
                    <span>Nhà cung cấp</span>
                </a>
                <a href="{{ route('admin.activity-logs') }}" class="nav-link {{ request()->routeIs('admin.activity-logs') ? 'active' : '' }}">
                    <i class="fas fa-history"></i>
                    <span>Nhật ký hoạt động</span>
                </a>
            </div>
            @endif

            @if(Auth::user()->isAdmin() || Auth::user()->isManager() || (Auth::user()->role && Auth::user()->role->role_name == 'Nhân viên tiếp nhận'))
            <div class="nav-group">
                <div class="nav-label">Xưởng sửa chữa</div>
                <a href="{{ route('tech.tickets.index') }}" class="nav-link {{ request()->routeIs('tech.tickets.*') ? 'active' : '' }}">
                    <i class="fas fa-tools"></i>
                    <span>Phiếu sửa chữa</span>
                </a>
                <a href="{{ route('tech.warranties.index') }}" class="nav-link {{ request()->routeIs('tech.warranties.*') ? 'active' : '' }}">
                    <span>Phiếu bảo hành</span>
                </a>
                <a href="{{ route('tech.customers.index') }}" class="nav-link {{ request()->routeIs('tech.customers.*') ? 'active' : '' }}">
                    <i class="fas fa-user-friends"></i>
                    <span>Khách hàng</span>
                </a>
            </div>
            @endif

            <div class="nav-group">
                <div class="nav-label">Tài khoản</div>
                <form action="{{ route('logout') }}" method="POST" style="display: none;" id="logout-form">@csrf</form>
                <a href="#" class="nav-link" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Đăng xuất</span>
                </a>
            </div>
        </nav>
    </aside>

    <main class="main-wrapper">
        <header>
            <div class="page-title">
                <h1>@yield('page_title', 'Dashboard')</h1>
            </div>
            <div class="user-profile" style="display: flex; align-items: center; gap: 20px;">
                @php
                    $unreadCount = \App\Models\Notification::where('user_id', Auth::id())->where('is_read', false)->count();
                    $recentNotifications = \App\Models\Notification::where('user_id', Auth::id())->orderBy('created_at', 'desc')->limit(5)->get();
                @endphp
                <div class="notification-wrapper" style="position: relative; cursor: pointer;" id="notification-trigger">
                    <i class="fas fa-bell" style="font-size: 1.2rem; color: var(--secondary);"></i>
                    <span id="notif-count" style="display: none; position: absolute; top: -5px; right: -8px; background: #ef4444; color: white; border-radius: 50%; width: 18px; height: 18px; font-size: 0.7rem; display: flex; align-items: center; justify-content: center; border: 2px solid white;">0</span>
                    
                    <div id="notif-dropdown" style="display: none; position: absolute; right: 0; top: 30px; width: 320px; background: white; border-radius: 12px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); border: 1px solid #f1f5f9; z-index: 1000; padding: 10px;">
                        <div style="font-weight: 700; font-size: 0.9rem; padding: 10px; border-bottom: 1px solid #f1f5f9; display: flex; justify-content: space-between; align-items: center;">
                            <span>Thông báo mới</span>
                            <button id="mark-all-btn" style="background: none; border: none; font-size: 0.75rem; color: var(--primary); cursor: pointer; font-family: inherit; font-weight: 600;">Đánh dấu đã đọc</button>
                        </div>
                        <ul id="notif-list" style="list-style: none; padding: 0; margin: 0; max-height: 350px; overflow-y: auto;">
                            <!-- AJAX content here -->
                            <li style="padding: 20px; text-align: center; color: #94a3b8; font-size: 0.8rem;">Đang tải thông báo...</li>
                        </ul>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <span>Chào, <strong>{{ Auth::user()->name }}</strong></span>
                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=2563eb&color=fff" alt="User" style="width: 32px; height: 32px; border-radius: 50%;">
                </div>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
                <div class="card" style="background: #dcfce7; color: #166534; border: 1px solid #bbf7d0;">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    @yield('scripts')
    <script src="https://js.pusher.com/8.0.1/pusher.min.js"></script>
    <script>
        // Bật log để debug Socket (Dành cho buổi Demo)
        Pusher.logToConsole = true;

        // WebSocket Setup (Laravel Reverb)
        const reverbKey = "{{ env('REVERB_APP_KEY', 'maintenancekey') }}";
        const reverbHost = window.location.hostname; // Tự động nhận IP/Domain hiện tại
        const reverbPort = "{{ env('REVERB_PORT', '8080') }}";
        const reverbScheme = "{{ env('REVERB_SCHEME', 'http') }}";

        console.log("Connecting to Socket at:", `${reverbScheme}://${reverbHost}:${reverbPort}`);

        const pusher = new Pusher(reverbKey, {
            wsHost: reverbHost,
            wsPort: reverbPort,
            forceTLS: reverbScheme === 'https',
            enabledTransports: ['ws', 'wss'],
            cluster: 'mt1',
            authEndpoint: '/broadcasting/auth',
            auth: {
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            }
        });

        // Setup channel for current user
        const userId = "{{ Auth::id() }}";
        const channel = pusher.subscribe(`private-App.Models.User.${userId}`);

        channel.bind('NotificationSent', function(data) {
            console.log("Socket notification (short name) received:", data);
            fetchNotifications(); 
            triggerPulseAnimation(data);
        });

        channel.bind('App\\Events\\NotificationSent', function(data) {
            console.log("Socket notification (full name) received:", data);
            fetchNotifications(); 
            triggerPulseAnimation(data);
        });

        function triggerPulseAnimation(data) {
            // Updated to handle data for toasts
            const badge = document.getElementById('notif-count');
            if (badge) {
                badge.style.animation = 'pulse 1s infinite';
                setTimeout(() => { badge.style.animation = 'none'; }, 5000);
            }

            // Show Toast
            if (data && data.notification) {
                const notif = data.notification;
                showToast(notif.title, notif.message, notif.link);
            }
        }

        function showToast(title, message, link) {
            const container = document.getElementById('toast-container');
            if (!container) return;

            const toast = document.createElement('div');
            toast.className = 'toast-item';
            toast.onclick = () => { if(link) window.location.href = link; };
            
            toast.innerHTML = `
                <div class="toast-title">
                    <i class="fas fa-bell toast-icon"></i>
                    <span>${title}</span>
                </div>
                <div class="toast-msg">${message}</div>
            `;

            container.appendChild(toast);

            // Auto remove
            setTimeout(() => {
                toast.style.opacity = '0';
                toast.style.transform = 'translateY(-20px)';
                setTimeout(() => toast.remove(), 400);
            }, 6000);
        }

        // Notification UI Logic
        const dropdown = document.getElementById('notif-dropdown');
        const trigger = document.getElementById('notification-trigger');
        const countBadge = document.getElementById('notif-count');
        const notifList = document.getElementById('notif-list');
        const markAllBtn = document.getElementById('mark-all-btn');

        if (trigger) {
            trigger.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdown.style.display = dropdown.style.display === 'none' ? 'block' : 'none';
            });
        }

        document.addEventListener('click', () => { if(dropdown) dropdown.style.display = 'none'; });
        if (dropdown) dropdown.addEventListener('click', (e) => { e.stopPropagation(); });

        async function fetchNotifications() {
            try {
                const response = await fetch('{{ route("notifications.unread") }}');
                const data = await response.json();
                
                if (countBadge) {
                    if (data.count > 0) {
                        countBadge.innerText = data.count;
                        countBadge.style.display = 'flex';
                    } else {
                        countBadge.style.display = 'none';
                    }
                }

                if (notifList) {
                    if (data.notifications.length > 0) {
                        let html = '';
                        data.notifications.forEach(n => {
                            html += `
                                <li style="padding: 10px; border-bottom: 1px solid #f8fafc; cursor: pointer; background: ${n.is_read ? 'white' : '#f0f9ff'};" onclick="window.location.href='${n.link || '#'}'">
                                    <div style="font-size: 0.85rem; font-weight: 600;">${n.title}</div>
                                    <div style="font-size: 0.75rem; color: #64748b; margin-top: 4px;">${n.message}</div>
                                    <div style="font-size: 0.65rem; color: #94a3b8; margin-top: 5px;">${n.time_human}</div>
                                </li>
                            `;
                        });
                        notifList.innerHTML = html;
                    } else {
                        notifList.innerHTML = '<li style="padding: 20px; text-align: center; color: #94a3b8; font-size: 0.8rem;">Chưa có thông báo mới.</li>';
                    }
                }
            } catch (error) { console.error("Fetch error:", error); }
        }

        fetchNotifications();

        if (markAllBtn) {
            markAllBtn.addEventListener('click', async () => {
                try {
                    await fetch('{{ route("notifications.markAllRead") }}', {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                    });
                    fetchNotifications();
                } catch (error) { console.error(error); }
            });
        }

        // Auto format mask-money
        document.addEventListener('input', function(e) {
            if (e.target.classList.contains('mask-money')) {
                let cursorPosition = e.target.selectionStart;
                let originalLength = e.target.value.length;
                let value = e.target.value.replace(/[^0-9]/g, '');
                if (value === "") { e.target.value = ""; return; }
                let formattedValue = new Intl.NumberFormat('en-US').format(value);
                e.target.value = formattedValue;
                let newLength = e.target.value.length;
                e.target.setSelectionRange(cursorPosition + (newLength - originalLength), cursorPosition + (newLength - originalLength));
            }
        });

        document.addEventListener('submit', function(e) {
            const moneyInputs = e.target.querySelectorAll('.mask-money');
            moneyInputs.forEach(input => {
                input.value = input.value.length > 0 ? input.value.replace(/,/g, '') : '';
            });
        });

        // Trigger Toast for Laravel Session messages
        @if(session('success'))
            showToast('Thành công', "{{ session('success') }}");
        @endif
        @if(session('error'))
            showToast('Lỗi', "{{ session('error') }}");
        @endif
    </script>
    <div id="toast-container"></div>
</body>
</html>
