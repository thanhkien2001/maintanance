<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kết quả tra cứu - {{ $ticket->ticket_code }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #2563eb;
            --bg: #f8fafc;
            --white: #ffffff;
        }
        body { margin: 0; padding: 20px; font-family: 'Outfit', sans-serif; background: var(--bg); color: #1e293b; }
        .container { max-width: 600px; margin: 40px auto; }
        .header { text-align: center; margin-bottom: 30px; }
        .card { background: var(--white); border-radius: 20px; padding: 2rem; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .status-badge { display: inline-block; padding: 8px 16px; border-radius: 99px; font-weight: 700; font-size: 0.9rem; margin-bottom: 15px; }
        .status-Mới-tiếp-nhận { background: #e0f2fe; color: #0369a1; }
        .status-Đang-kiểm-tra { background: #fef3c7; color: #92400e; }
        .status-Đang-sửa { background: #e0f2fe; color: #0369a1; }
        .status-Chờ-linh-kiện { background: #fee2e2; color: #991b1b; }
        .status-Hoàn-thành { background: #dcfce7; color: #166534; }
        .status-Đã-trả-khách { background: #f3f4f6; color: #4b5563; }
        
        /* Timeline */
        .timeline { position: relative; padding-left: 30px; margin-top: 30px; }
        .timeline::before { content: ''; position: absolute; left: 0; top: 0; height: 100%; width: 2px; background: #e2e8f0; }
        .step { position: relative; margin-bottom: 25px; }
        .step::after { content: ''; position: absolute; left: -34px; top: 4px; width: 10px; height: 10px; border-radius: 50%; background: #cbd5e1; border: 4px solid var(--white); box-shadow: 0 0 0 2px #e2e8f0; }
        .step.active::after { background: var(--primary); box-shadow: 0 0 0 2px var(--primary); }
        .step-title { font-weight: 700; margin-bottom: 4px; }
        .step-desc { font-size: 0.85rem; color: #64748b; }

        .btn-back { display: block; text-align: center; color: var(--primary); text-decoration: none; font-weight: 600; margin-top: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2 style="font-weight: 800;">ALMUS <span style="color: var(--primary);">Tech</span></h2>
        </div>

        <div class="card">
            <div style="text-align: center;">
                <div class="status-badge status-{{ str_replace(' ', '-', $ticket->status) }}">
                    {{ $ticket->status }}
                </div>
                <h1 style="margin: 0; font-size: 1.5rem; font-weight: 800;">{{ $ticket->ticket_code }}</h1>
                <p style="color: #64748b;">Thiết bị: {{ $ticket->device->brand }} {{ $ticket->device->model }}</p>
            </div>

            <div class="timeline">
                <div class="step active">
                    <div class="step-title">Tiếp nhận thiết bị</div>
                    <div class="step-desc">{{ $ticket->received_date->format('d/m/Y H:i') }}</div>
                </div>
                
                <div class="step {{ in_array($ticket->status, ['Đang sửa', 'Hoàn thành', 'Đã trả khách']) ? 'active' : '' }}">
                    <div class="step-title">Đang xử lý</div>
                    <div class="step-desc">Kỹ thuật viên đang kiểm tra và thay thế linh kiện</div>
                </div>

                <div class="step {{ in_array($ticket->status, ['Hoàn thành', 'Đã trả khách']) ? 'active' : '' }}">
                    <div class="step-title">Sẵn sàng bàn giao</div>
                    <div class="step-desc">Thiết bị đã sửa xong, vui lòng đến nhận máy</div>
                </div>
            </div>
        </div>

        <div class="card">
            <h4 style="margin-top: 0; margin-bottom: 15px;">Hình ảnh thiết bị</h4>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 10px;">
                @foreach($ticket->images as $image)
                    <img src="{{ asset('storage/' . $image->image_path) }}" style="width: 100%; aspect-ratio: 1/1; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0;">
                @endforeach
                @if($ticket->images->isEmpty())
                    <p style="color: #64748b; font-size: 0.9rem;">Chưa có hình ảnh được tải lên.</p>
                @endif
            </div>
        </div>

        <div class="card">
            <h4 style="margin-top: 0; margin-bottom: 15px;">Chi tiết thiết bị</h4>
            <div style="display: flex; flex-direction: column; gap: 8px; font-size: 0.9rem;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Số Serial:</span>
                    <span style="font-weight: 600;">{{ $ticket->device->serial_number }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Lỗi ghi nhận:</span>
                    <span style="font-weight: 600;">{{ $ticket->description }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; border-top: 1px solid #f1f5f9; padding-top: 8px; margin-top: 8px;">
                    <span style="color: #64748b;">Tổng dự chi:</span>
                    <span style="font-weight: 800; color: #16a34a;">{{ number_format($ticket->total_price) }}đ</span>
                </div>
            </div>
        </div>

        <a href="{{ route('track') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Tra cứu mã khác
        </a>
    </div>
</body>
</html>
