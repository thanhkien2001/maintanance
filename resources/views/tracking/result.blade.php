<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiến độ sửa chữa - {{ $ticket->ticket_code }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --secondary: #0ea5e9;
            --bg-dark: #0f172a;
            --bg-card: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--bg-dark);
            background-image: radial-gradient(circle at 50% 0%, rgba(59, 130, 246, 0.15), transparent 50%);
            color: var(--text-main);
            padding: 2rem 1rem;
            min-height: 100vh;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
        }

        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            color: white;
        }

        .logo { font-size: 1.8rem; font-weight: 800; display: flex; align-items: center; gap: 10px; }
        .logo i { color: var(--primary); }

        .btn-action {
            padding: 10px 20px;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            backdrop-filter: blur(10px);
            transition: all 0.3s;
            border: 1px solid rgba(255,255,255,0.1);
            cursor: pointer;
        }

        .btn-action:hover { background: rgba(255, 255, 255, 0.2); transform: translateY(-2px); }
        .btn-primary { background: var(--primary); border: none; }
        .btn-primary:hover { background: var(--primary-dark); }

        .card {
            background: var(--bg-card);
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Gradient header inside card */
        .card-header-gradient {
            background: linear-gradient(135deg, rgba(59, 130, 246, 0.1), rgba(14, 165, 233, 0.1));
            margin: -2.5rem -2.5rem 2.5rem -2.5rem;
            padding: 2.5rem;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 20px;
        }

        .ticket-title { font-size: 1.8rem; font-weight: 800; color: var(--text-main); margin-bottom: 5px; }
        .ticket-subtitle { color: var(--text-muted); font-size: 1.05rem; }

        .qr-wrapper {
            background: white;
            padding: 10px;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            text-align: center;
        }

        /* Modern Horizontal Stepper */
        .stepper {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin-bottom: 3rem;
            margin-top: 1rem;
        }
        
        .stepper::before {
            content: '';
            position: absolute;
            top: 24px;
            left: 0;
            right: 0;
            height: 4px;
            background: #e2e8f0;
            z-index: 1;
            border-radius: 4px;
        }

        .step {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            width: 20%;
        }

        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #94a3b8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            font-weight: bold;
            border: 4px solid var(--bg-card);
            transition: all 0.3s;
        }

        .step.active .step-icon {
            background: var(--primary);
            color: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
        }

        .step.completed .step-icon {
            background: #10b981;
            color: white;
        }

        .step-label {
            margin-top: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text-muted);
        }

        .step.active .step-label { color: var(--primary); font-weight: 700; }
        .step.completed .step-label { color: #10b981; }

        /* Grid Layout for details */
        .details-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 2rem;
        }

        .info-box {
            background: #f8fafc;
            border-radius: 16px;
            padding: 1.5rem;
            border: 1px solid #e2e8f0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed #cbd5e1;
        }
        .info-row:last-child { margin-bottom: 0; padding-bottom: 0; border-bottom: none; }
        .info-label { color: var(--text-muted); }
        .info-value { font-weight: 600; text-align: right; }

        .price-total {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 1.5rem;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);
        }

        .price-label { font-size: 0.9rem; opacity: 0.9; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; }
        .price-amount { font-size: 2.2rem; font-weight: 800; line-height: 1; }

        /* Forms & Actions */
        textarea {
            width: 100%; padding: 15px; border: 2px solid #e2e8f0; border-radius: 12px;
            font-family: inherit; font-size: 0.95rem; resize: vertical; outline: none; transition: 0.3s;
        }
        textarea:focus { border-color: var(--primary); }

        .image-gallery {
            display: flex; gap: 10px; overflow-x: auto; padding-bottom: 10px;
        }
        .image-gallery img {
            width: 100px; height: 100px; object-fit: cover; border-radius: 12px; border: 1px solid #e2e8f0;
        }

        @media (max-width: 768px) {
            .details-grid { grid-template-columns: 1fr; gap: 1.5rem; }
            .card { padding: 1.25rem; border-radius: 16px; }
            .card-header-gradient { margin: -1.25rem -1.25rem 1.25rem -1.25rem; padding: 1.5rem; text-align: center; justify-content: center; }
            .qr-wrapper { margin: 0 auto; }
            
            /* Responsive Stepper (Vertical on mobile) */
            .stepper { flex-direction: column; align-items: flex-start; gap: 15px; padding-left: 20px; }
            .stepper::before { left: 44px; top: 0; bottom: 0; width: 4px; height: 100%; }
            .step { flex-direction: row; width: 100%; text-align: left; gap: 15px; }
            .step-label { margin-top: 0; font-size: 1rem; }
            .ticket-title { font-size: 1.5rem; }
            .btn-action { width: 100%; justify-content: center; padding: 12px; }
            .top-nav { flex-direction: column; gap: 15px; }
        }

        @media print {
            body { background: white; color: black; padding: 0; }
            .top-nav, .btn-action, .interactive-section { display: none !important; }
            .card { box-shadow: none; border: 1px solid #ccc; padding: 0; margin: 0; }
            .card-header-gradient { margin: 0; border-bottom: 2px solid #000; padding: 20px; background: none !important; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Top Nav -->
        <div class="top-nav">
            <div class="logo"><i class="fas fa-microchip"></i> ALMUS Tech</div>
            <div style="display: flex; gap: 10px;">
                <a href="{{ route('track') }}" class="btn-action"><i class="fas fa-search"></i> Tra mã khác</a>
                <button onclick="window.print()" class="btn-action btn-primary"><i class="fas fa-print"></i> Biên nhận (PDF)</button>
                @auth
                    @if(in_array(Auth::user()->role->role_name, ['Admin', 'Quản lý', 'Kỹ thuật viên', 'Nhân viên tiếp nhận']))
                        <a href="{{ route('tech.tickets.edit', $ticket->id) }}" class="btn-action" style="background: #10b981; border: none;"><i class="fas fa-edit"></i> Chỉnh sửa (Staff)</a>
                    @endif
                @endauth
            </div>
        </div>

        <div class="card">
            <!-- Header Info -->
            <div class="card-header-gradient">
                <div>
                    <div style="display: inline-block; padding: 6px 16px; background: rgba(59, 130, 246, 0.2); color: var(--primary-dark); font-weight: 700; border-radius: 99px; margin-bottom: 15px; font-size: 0.9rem;">
                        <i class="fas fa-circle" style="font-size: 0.6rem; vertical-align: middle; margin-right: 5px;"></i> {{ $ticket->status }}
                    </div>
                    <h1 class="ticket-title">{{ $ticket->ticket_code }}</h1>
                    <p class="ticket-subtitle">{{ $ticket->device->category->category_name }} • {{ $ticket->device->brand }} {{ $ticket->device->model }}</p>
                </div>
                <div class="qr-wrapper">
                    <!-- Dynamic URL based on current host (Handles ngrok/public IP automatically) -->
                    @php
                        $trackingUrl = request()->getSchemeAndHttpHost() . route('track.search', [
                            'ticket_code' => $ticket->ticket_code, 
                            'phone' => $ticket->customer->phone
                        ], false);
                    @endphp
                    {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(100)->generate($trackingUrl) !!}
                    <div style="font-size: 0.7rem; color: #64748b; margin-top: 5px; font-weight: 600;">Quét để lưu</div>
                </div>
            </div>

            <!-- Visual Stepper -->
            @php
                $statusMapping = [
                    'Mới tiếp nhận' => 1,
                    'Đang kiểm tra' => 2,
                    'Chờ linh kiện' => 2, // Grouped with checking
                    'Đang sửa' => 3,
                    'Hoàn thành' => 4,
                    'Đã trả khách' => 5
                ];
                $currentStep = $statusMapping[$ticket->status] ?? 1;
            @endphp
            <div class="stepper">
                <div class="step {{ $currentStep > 1 ? 'completed' : ($currentStep == 1 ? 'active' : '') }}">
                    <div class="step-icon"><i class="fas fa-clipboard-check"></i></div>
                    <div class="step-label">Tiếp nhận</div>
                </div>
                <div class="step {{ $currentStep > 2 ? 'completed' : ($currentStep == 2 ? 'active' : '') }}">
                    <div class="step-icon"><i class="fas fa-microscope"></i></div>
                    <div class="step-label">Chẩn đoán</div>
                </div>
                <div class="step {{ $currentStep > 3 ? 'completed' : ($currentStep == 3 ? 'active' : '') }}">
                    <div class="step-icon"><i class="fas fa-tools"></i></div>
                    <div class="step-label">Sửa chữa</div>
                </div>
                <div class="step {{ $currentStep > 4 ? 'completed' : ($currentStep == 4 ? 'active' : '') }}">
                    <div class="step-icon"><i class="fas fa-check-double"></i></div>
                    <div class="step-label">Hoàn thành</div>
                </div>
                <div class="step {{ $currentStep == 5 ? 'completed' : '' }}">
                    <div class="step-icon"><i class="fas fa-handshake"></i></div>
                    <div class="step-label">Bàn giao</div>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="details-grid">
                <div>
                    <h3 style="margin-bottom: 15px; font-weight: 700;"><i class="fas fa-info-circle" style="color: var(--primary);"></i> Chi tiết tình trạng</h3>
                    <div class="info-box">
                        <div class="info-row"><span class="info-label">Kỹ thuật viên</span><span class="info-value">{{ $ticket->technician->name ?? 'Hệ thống đang sắp xếp' }}</span></div>
                        <div class="info-row"><span class="info-label">Ngày nhận máy</span><span class="info-value">{{ $ticket->received_date->format('d/m/Y H:i') }}</span></div>
                        <div class="info-row"><span class="info-label">Ngày dự kiến trả</span><span class="info-value">{{ $ticket->expected_return_date ? $ticket->expected_return_date->format('d/m/Y') : 'Chưa xác định' }}</span></div>
                        <div class="info-row" style="flex-direction: column; gap: 8px;">
                            <span class="info-label">Mô tả lối / Ghi chú:</span>
                            <span class="info-value" style="text-align: left; background: white; padding: 10px; border-radius: 8px; border: 1px solid #e2e8f0; font-weight: 400;">
                                {{ $ticket->description }}
                            </span>
                        </div>
                    </div>

                    @if($ticket->images->isNotEmpty())
                    <h4 style="margin-top: 20px; margin-bottom: 10px;">Hình ảnh thiết bị</h4>
                    <div class="image-gallery">
                        @foreach($ticket->images as $image)
                            <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $image->image_path) }}" alt="Repair Image">
                            </a>
                        @endforeach
                    </div>
                    @endif
                </div>

                <div>
                    <h3 style="margin-bottom: 15px; font-weight: 700;"><i class="fas fa-file-invoice-dollar" style="color: var(--primary);"></i> Chi phí dự kiến</h3>
                    <div class="price-total">
                        <div class="price-label">Tổng thanh toán</div>
                        <div class="price-amount">{{ number_format($ticket->quote_price, 0, ',', '.') }}<span style="font-size: 1.2rem; font-weight: 600;">đ</span></div>
                    </div>

                    <!-- Approve Quote Action -->
                    @if($ticket->is_manager_approved && !$ticket->is_confirmed)
                    <div class="interactive-section" style="margin-top: 20px; padding: 15px; background: #fffbeb; border: 1px dashed #f59e0b; border-radius: 16px;">
                        <p style="margin-top: 0; font-weight: 700; color: #92400e; margin-bottom: 10px;">⚠️ Phê duyệt báo giá</p>
                        <p style="font-size: 0.85rem; color: #b45309; margin-bottom: 15px;">Chúng tôi đã kiểm tra và lên báo giá. Vui lòng xác nhận để KTV tiến hành ngay.</p>
                        
                        <div style="display: flex; gap: 10px;">
                            <form action="{{ route('track.confirm', $ticket->id) }}" method="POST" style="flex: 1;">
                                @csrf <input type="hidden" name="action" value="confirm">
                                <button type="submit" class="btn-action" style="width: 100%; background: #10b981; border: none; justify-content: center;">Đồng ý sửa</button>
                            </form>
                            <button onclick="document.getElementById('reject-form').style.display='block'" class="btn-action" style="flex: 1; background: #ef4444; border: none; justify-content: center;">Từ chối</button>
                        </div>
                        
                        <div id="reject-form" style="display: none; margin-top: 15px;">
                            <form action="{{ route('track.confirm', $ticket->id) }}" method="POST">
                                @csrf <input type="hidden" name="action" value="reject">
                                <textarea name="reason" placeholder="Lý do từ chối (VD: Giá cao, Không muốn sửa)..." required style="margin-bottom: 10px;"></textarea>
                                <button type="submit" class="btn-action" style="width: 100%; background: #1e293b; justify-content: center;">Gửi từ chối</button>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Chat / Message Box -->
            @if(in_array($currentStep, [1, 2, 3]))
            <div class="interactive-section" style="margin-top: 30px; padding: 20px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 16px;">
                <h3 style="margin-top: 0; font-weight: 700; font-size: 1.1rem; color: var(--text-main); display: flex; align-items: center; gap: 8px;">
                    <i class="fas fa-comment-dots" style="color: var(--primary);"></i> Nhắn tin trực tiếp với KTV
                </h3>
                
                @if($ticket->customer_note)
                    <div style="background: white; padding: 15px; border-radius: 12px; border-left: 4px solid var(--primary); margin-bottom: 15px; font-size: 0.95rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);">
                        <div style="font-weight: 700; font-size: 0.8rem; color: var(--primary); margin-bottom: 5px;">Bạn đã gửi:</div>
                        {{ $ticket->customer_note }}
                    </div>
                @endif
                
                <form action="{{ route('track.note', $ticket->id) }}" method="POST">
                    @csrf
                    <div style="display: flex; gap: 10px;">
                        <textarea name="note" placeholder="Thêm mô tả về tình trạng máy, hoặc dặn dò KTV..." rows="2" required></textarea>
                        <button type="submit" style="background: var(--primary); color: white; border: none; border-radius: 12px; padding: 0 25px; cursor: pointer; transition: 0.3s;"><i class="fas fa-paper-plane" style="font-size: 1.2rem;"></i></button>
                    </div>
                </form>
            </div>
            @endif

            <!-- Review / Rating -->
            @if($currentStep >= 4 && !$ticket->rating)
            <div class="interactive-section" style="margin-top: 30px; text-align: center; padding: 2rem; background: linear-gradient(to right, #f0fdf4, #ecfdf5); border-radius: 16px; border: 1px dashed #10b981;">
                <h3 style="color: #047857; margin-bottom: 10px;">Cảm ơn bạn đã sử dụng dịch vụ!</h3>
                <p style="color: #065f46; font-size: 0.95rem; margin-bottom: 20px;">Đánh giá của bạn giúp chúng tôi phục vụ tốt hơn mỗi ngày.</p>
                <form action="{{ route('track.rate', $ticket->id) }}" method="POST">
                    @csrf
                    <div style="font-size: 2.2rem; margin-bottom: 20px;">
                        @for($i=1; $i<=5; $i++)
                            <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" style="display: none;" required>
                            <label for="star{{ $i }}" style="cursor: pointer; color: #cbd5e1; transition: 0.2s;" onmouseover="highlightStars( {{$i}} )" onmouseout="resetStars()" onclick="setRating( {{$i}} )">
                                <i class="fas fa-star star-icon" data-index="{{ $i }}"></i>
                            </label>
                        @endfor
                    </div>
                    <textarea name="feedback" placeholder="Viết vài dòng chia sẻ cảm nhận của bạn (không bắt buộc)..." rows="3" style="width: 80%; margin: 0 auto 15px auto; display: block; border-color: #a7f3d0; background: rgba(255,255,255,0.8);"></textarea>
                    <button type="submit" class="btn-action" style="background: #10b981; padding: 12px 30px; border: none;"><i class="fas fa-star"></i> Gửi đánh giá</button>
                </form>
                <script>
                    let selectedRating = 0;
                    const stars = document.querySelectorAll('.star-icon');
                    function highlightStars(n) { stars.forEach(s => s.style.color = s.getAttribute('data-index') <= n ? '#fbbf24' : '#cbd5e1'); }
                    function resetStars() { highlightStars(selectedRating); }
                    function setRating(n) { selectedRating = n; highlightStars(n); }
                </script>
            </div>
            @elseif($ticket->rating)
            <div class="interactive-section" style="margin-top: 30px; text-align: center; padding: 1.5rem; background: #f0f9ff; border-radius: 16px; border: 1px solid #bae6fd;">
                <h3 style="color: #0369a1; margin-bottom: 10px;"><i class="fas fa-heart" style="color: #ef4444;"></i> Đã ghi nhận đánh giá</h3>
                <div style="color: #fbbf24; font-size: 1.5rem; margin-bottom: 10px;">
                    @for($i=1; $i<=5; $i++) <i class="fas fa-star" style="opacity: {{ $i <= $ticket->rating ? '1' : '0.3' }}"></i> @endfor
                </div>
                <p style="font-size: 0.95rem; font-style: italic; color: #0f172a;">"{{ $ticket->feedback_note }}"</p>
            </div>
            @endif

        </div>

    </div>
</body>
</html>
