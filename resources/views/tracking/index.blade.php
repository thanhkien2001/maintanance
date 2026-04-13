<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALMUS Tech - Cổng Thông Tin Khách Hàng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --secondary: #0ea5e9;
            --bg-dark: #0f172a;
            --text-light: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: var(--bg-dark);
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(59, 130, 246, 0.15), transparent 25%),
                radial-gradient(circle at 85% 30%, rgba(14, 165, 233, 0.15), transparent 25%);
            background-attachment: fixed;
            color: var(--text-light);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        /* Top Navigation & Modal */
        .top-nav-bar {
            position: absolute;
            top: 2rem;
            right: 2rem;
            z-index: 50;
        }

        .btn-login {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
            padding: 10px 24px;
            border-radius: 99px; /* Pill shape */
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-login:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 20px -5px rgba(0,0,0,0.3);
        }

        .modal-overlay {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(8px);
            display: flex; align-items: center; justify-content: center;
            z-index: 999; opacity: 0; pointer-events: none; transition: 0.3s ease;
        }
        
        .modal-overlay.active { opacity: 1; pointer-events: auto; }

        .modal-content {
            background: rgba(30, 41, 59, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
            padding: 2.5rem; width: 100%; max-width: 420px;
            transform: translateY(30px) scale(0.95); transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            position: relative;
            box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);
        }
        
        .modal-overlay.active .modal-content { transform: translateY(0) scale(1); }

        .modal-close {
            position: absolute; top: 20px; right: 20px;
            background: rgba(255,255,255,0.1); border: none; color: var(--text-muted);
            width: 35px; height: 35px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; cursor: pointer; transition: 0.2s;
        }
        .modal-close:hover { background: #ef4444; color: white; transform: rotate(90deg); }

        /* Decorative Background Elements */
        .decor-blob {
            position: absolute;
            filter: blur(80px);
            z-index: -1;
            opacity: 0.5;
            animation: float 10s infinite ease-in-out alternate;
        }
        .blob-1 { top: -10%; left: -10%; width: 400px; height: 400px; background: var(--primary); }
        .blob-2 { bottom: -10%; right: -10%; width: 500px; height: 500px; background: #8b5cf6; animation-delay: -5s; }

        @keyframes float {
            0% { transform: translateY(0) scale(1); }
            100% { transform: translateY(20px) scale(1.05); }
        }

        .container {
            width: 100%;
            max-width: 1100px;
            padding: 2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 4rem;
            align-items: center;
            z-index: 10;
        }

        /* Left Side: Brand & Info */
        .brand-section { flex: 1; min-width: 300px; }
        .logo { font-size: 3.5rem; font-weight: 800; letter-spacing: -1px; margin-bottom: 1rem; display: flex; align-items: center; gap: 15px; }
        .logo-icon { background: linear-gradient(135deg, var(--primary), var(--secondary)); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .brand-text span { color: var(--primary); }
        .tagline { font-size: 1.25rem; color: var(--text-muted); line-height: 1.6; margin-bottom: 2rem; font-weight: 300; }
        .features { display: flex; flex-direction: column; gap: 1.2rem; }
        .feature-item { display: flex; align-items: center; gap: 15px; font-size: 1.05rem; color: #cbd5e1; }
        .feature-icon { width: 40px; height: 40px; border-radius: 12px; background: rgba(59, 130, 246, 0.1); color: var(--primary); display: flex; align-items: center; justify-content: center; font-size: 1.2rem; }

        /* Right Side: Form Card */
        .form-wrapper { flex: 1; min-width: 350px; max-width: 480px; }
        .glass-card { background: rgba(30, 41, 59, 0.7); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 30px; padding: 3rem; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); }
        .card-header { margin-bottom: 2rem; text-align: center; }
        .card-header h2 { font-size: 1.8rem; font-weight: 700; margin-bottom: 0.5rem; }
        .card-header p { color: var(--text-muted); font-size: 0.95rem; }
        
        .input-group { margin-bottom: 1.5rem; position: relative; }
        .input-group i { position: absolute; top: 50%; left: 18px; transform: translateY(-50%); color: var(--text-muted); font-size: 1.1rem; transition: color 0.3s; }
        input[type="text"], input[type="email"], input[type="password"] { width: 100%; padding: 16px 16px 16px 50px; background: rgba(15, 23, 42, 0.6); border: 2px solid rgba(148, 163, 184, 0.1); border-radius: 16px; color: white; font-size: 1.05rem; outline: none; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        input[type="text"]:hover, input[type="email"]:hover, input[type="password"]:hover { border-color: rgba(148, 163, 184, 0.3); background: rgba(15, 23, 42, 0.8); }
        input[type="text"]:focus, input[type="email"]:focus, input[type="password"]:focus { border-color: var(--primary); background: rgba(15, 23, 42, 0.9); box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.15); }
        input[type="text"]:focus + i, input[type="email"]:focus + i, input[type="password"]:focus + i { color: var(--primary); }

        .btn-track { width: 100%; padding: 16px; background: linear-gradient(135deg, var(--primary), var(--secondary)); color: white; border: none; border-radius: 16px; font-size: 1.1rem; font-weight: 700; cursor: pointer; transition: all 0.3s; box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4); display: flex; align-items: center; justify-content: center; gap: 10px; }
        .btn-track:hover { transform: translateY(-3px); box-shadow: 0 15px 25px -5px rgba(59, 130, 246, 0.5); }
        .btn-track:active { transform: translateY(0); }

        .error-msg { background: rgba(239, 68, 68, 0.1); color: #fca5a5; padding: 12px 16px; border-radius: 12px; border: 1px solid rgba(239, 68, 68, 0.2); margin-bottom: 2rem; font-size: 0.95rem; display: flex; align-items: center; gap: 10px; }
        .footer-note { text-align: center; margin-top: 2rem; color: #64748b; font-size: 0.85rem; }

        @media (max-width: 900px) {
            .container { flex-direction: column; text-align: center; gap: 2rem; margin-top: 50px; }
            .features { align-items: center; }
            .logo { justify-content: center; }
            .top-nav-bar { top: 1rem; right: 1rem; }
            .btn-login span { display: none; }
        }

        @media (max-width: 600px) {
            .logo { font-size: 2.5rem; }
            .tagline { font-size: 1.1rem; }
            .glass-card { padding: 1.5rem !important; border-radius: 20px; }
            .brand-section { min-width: 100%; }
            .form-wrapper { min-width: 100%; }
            .modal-content { padding: 1.5rem; width: 90%; }
        }
    </style>
</head>
<body>
    <div class="decor-blob blob-1"></div>
    <div class="decor-blob blob-2"></div>

    <!-- Top Navigation -->
    <div class="top-nav-bar">
        @auth
            <a href="{{ route('admin.dashboard') }}" class="btn-login" style="background: rgba(59, 130, 246, 0.2); border-color: var(--primary);">
                <i class="fas fa-desktop"></i>
                <span>Tới trang quản lý</span>
            </a>
        @else
            <button class="btn-login" onclick="openLoginModal()">
                <i class="fas fa-lock"></i>
                <span>Đăng nhập </span>
            </button>
        @endauth
    </div>

    <!-- Main Container -->
    <div class="container">
        <div class="brand-section">
            <div class="logo">
                <i class="fas fa-microchip logo-icon"></i> 
                <div class="brand-text">ALMUS <span>Tech</span></div>
            </div>
            <p class="tagline">Trải nghiệm dịch vụ bảo hành và sửa chữa chuyên nghiệp, minh bạch và nhanh chóng. Mọi tiến trình đều nằm trong tầm tay bạn.</p>
            
            <div class="features">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <span>Cập nhật trạng thái tức thời (Real-time)</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-shield-check"></i></div>
                    <span>Minh bạch 100% chi phí và linh kiện</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-comments"></i></div>
                    <span>Phản hồi trực tiếp với Kỹ thuật viên</span>
                </div>
            </div>
        </div>

        <div class="form-wrapper">
            <div class="glass-card">
                <div class="card-header">
                    <h2>Tra cứu thiết bị</h2>
                    <p>Nhập mã phiếu của bạn để kiểm tra tiến trình</p>
                </div>

                @if(session('error'))
                <div class="error-msg">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
                @endif

                <form action="{{ route('track.search') }}" method="GET">
                    @csrf
                    <div class="input-group">
                        <input type="text" name="ticket_code" placeholder="Mã phiếu (VD: ALMUS-XXXXXX)" required autocomplete="off" value="{{ request('ticket_code') }}">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                    
                    @if(!session('last_tracked_ticket'))
                    <div class="input-group">
                        <input type="text" name="phone" placeholder="Số điện thoại đã đăng ký" required>
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    @endif

                    <button type="submit" class="btn-track">
                        <i class="fas fa-search"></i> Kiểm tra ngay
                    </button>
                </form>

                <div class="footer-note">
                    ALMUS Technology &copy; {{ date('Y') }}. Bảo mật thông tin tuyệt đối.
                </div>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div class="modal-overlay" id="loginModal" onclick="if(event.target === this) closeLoginModal()">
        <div class="modal-content">
            <button class="modal-close" onclick="closeLoginModal()"><i class="fas fa-times"></i></button>
            <div style="text-align: center; margin-bottom: 25px;">
                <div style="width: 70px; height: 70px; background: rgba(59, 130, 246, 0.1); color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 15px auto;">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h2 style="font-size: 1.6rem; font-weight: 700;">Đăng nhập hệ thống</h2>
                <p style="color: var(--text-muted); font-size: 0.95rem; margin-top: 5px;">Khu vực dành riêng cho KTV và Quản lý</p>
            </div>
            
            @if($errors->any())
                <div class="error-msg" style="padding: 12px; margin-bottom: 20px; font-size: 0.9rem; background: rgba(239,68,68,0.15); border: 1px solid rgba(239,68,68,0.3);">
                    <i class="fas fa-exclamation-triangle" style="color: #ef4444;"></i> {{ $errors->first() }}
                </div>
                <script>
                    document.addEventListener("DOMContentLoaded", () => { openLoginModal(); });
                </script>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="input-group">
                    <input type="email" name="email" placeholder="Email nhân viên" required>
                    <i class="fas fa-at"></i>
                </div>
                <div class="input-group">
                    <input type="password" name="password" placeholder="Mật khẩu" required>
                    <i class="fas fa-lock"></i>
                </div>
                <!-- optional: remember -->
                <div style="margin-bottom: 20px; font-size: 0.9rem; color: #cbd5e1; display: flex; align-items: center; gap: 8px;">
                    <input type="checkbox" name="remember" id="remember" style="width: 16px; height: 16px; margin:0; padding:0; display:inline-block;">
                    <label for="remember" style="cursor: pointer; user-select: none;">Nhớ tài khoản</label>
                </div>
                
                <button type="submit" class="btn-track" style="margin-top: 10px;">
                    Vào hệ thống <i class="fas fa-sign-in-alt"></i>
                </button>
            </form>
        </div>
    </div>

    <script>
        function openLoginModal() {
            document.getElementById('loginModal').classList.add('active');
            // Prevent body scroll
            document.body.style.overflow = 'hidden';
        }
        function closeLoginModal() {
            document.getElementById('loginModal').classList.remove('active');
            // Restore body scroll
            document.body.style.overflow = '';
        }
    </script>
</body>
</html>