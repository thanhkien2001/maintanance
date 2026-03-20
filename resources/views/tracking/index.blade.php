<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALMUS Tech - Tra cứu sửa chữa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --bg: #0f172a;
            --white: #ffffff;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-image: radial-gradient(circle at 20% 30%, rgba(37, 99, 235, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(37, 99, 235, 0.1) 0%, transparent 50%);
        }

        .container {
            width: 100%;
            max-width: 500px;
            padding: 2rem;
            text-align: center;
        }

        .logo {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .logo span {
            color: white;
        }

        .subtitle {
            color: #94a3b8;
            margin-bottom: 3rem;
            font-size: 1.1rem;
        }

        .search-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            padding: 2.5rem;
            border-radius: 24px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .input-group {
            margin-bottom: 1.5rem;
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #cbd5e1;
        }

        input {
            width: 100%;
            padding: 15px 0px;
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            outline: none;
            transition: all 0.3s;
        }

        input:focus {
            border-color: var(--primary);
            background: rgba(255, 255, 255, 0.1);
        }

        .btn-track {
            width: 100%;
            padding: 15px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
        }

        .btn-track:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .error-msg {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">
            <i class="fas fa-microchip"></i> ALMUS <span>Tech</span>
        </div>
        <div class="subtitle">Hệ thống tra cứu tiến độ sửa chữa</div>

        <div class="search-card">
            @if(session('error'))
            <div class="error-msg">{{ session('error') }}</div>
            @endif

            <form action="{{ route('track.search') }}" method="GET">
                @csrf
                <div class="input-group">
                    <label>Mã phiếu sửa chữa</label>
                    <input type="text" name="ticket_code" placeholder="Ví dụ: ALMUS-XXXXXX" required autocomplete="off" value="{{ request('ticket_code') }}">
                </div>
                
                @if(!session('last_tracked_ticket'))
                <div class="input-group">
                    <label>Số điện thoại xác minh</label>
                    <input type="text" name="phone" placeholder="Nhập SĐT đã đăng ký" required>
                </div>
                @endif

                <button type="submit" class="btn-track">
                    <i class="fas fa-search"></i> Kiểm tra ngay
                </button>
            </form>
        </div>

        <p style="margin-top: 2rem; color: #64748b; font-size: 0.9rem;">
            &copy; 2024 ALMUS Technology Co., Ltd. Bảo lưu mọi quyền.
        </p>
    </div>
</body>

</html>