<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ALMUS Tech - Trung tâm Bảo hành & Sửa chữa</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; height: 100vh; display: flex; align-items: center; justify-content: center; background: #f8fafc; }
        .hero { text-align: center; }
        .btn { padding: 15px 30px; border-radius: 12px; font-weight: 700; text-decoration: none; display: inline-block; transition: 0.3s; }
        .btn-blue { background: #2563eb; color: #fff; }
        .btn-outline { border: 2px solid #2563eb; color: #2563eb; margin-left: 10px; }
    </style>
</head>
<body>
    <div class="hero">
        <h1 style="font-size: 3rem; margin-bottom: 10px;">ALMUS <span style="color: #2563eb;">Tech</span></h1>
        <p style="color: #64748b; margin-bottom: 40px; font-size: 1.2rem;">Đối tác tin cậy trong sửa chữa thiết bị công nghệ.</p>
        <div>
            <a href="{{ route('track') }}" class="btn btn-blue">TRA CỨU TIẾN ĐỘ</a>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">DÀNH CHO NHÂN VIÊN</a>
        </div>
    </div>
</body>
</html>
