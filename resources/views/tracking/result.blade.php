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
                    <span style="color: #64748b;">Loại thiết bị:</span>
                    <span style="font-weight: 600;">{{ $ticket->device->category->category_name }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Số Serial:</span>
                    <span style="font-weight: 600;">{{ $ticket->device->serial_number }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Kỹ thuật viên:</span>
                    <span style="font-weight: 600; color: var(--primary);">{{ $ticket->technician->name ?? 'Đang phân công' }}</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #64748b;">Lỗi ghi nhận:</span>
                    <span style="font-weight: 600;">{{ $ticket->description }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; border-top: 1px solid #f1f5f9; padding-top: 8px; margin-top: 8px;">
                    <span style="color: #64748b;">Chi phí dự kiến:</span>
                    <span style="font-weight: 800; color: #16a34a; font-size: 1.2rem;">{{ number_format($ticket->quote_price, 0, ',', '.') }}đ</span>
                </div>
            </div>

            @if($ticket->is_manager_approved && !$ticket->is_confirmed)
            <div style="margin-top: 20px; padding: 15px; background: #fffbeb; border: 1px dashed #f59e0b; border-radius: 12px;">
                <p style="margin-top: 0; font-weight: 600; color: #92400e;">⚠️ Yêu cầu xác nhận báo giá</p>
                <p style="font-size: 0.85rem; margin-bottom: 15px;">Vui lòng xác nhận mức phí trên để chúng tôi tiến hành sửa chữa.</p>
                <div style="display: flex; gap: 10px;">
                    <form action="{{ route('track.confirm', $ticket->id) }}" method="POST" style="flex: 1;">
                        @csrf
                        <input type="hidden" name="action" value="confirm">
                        <button type="submit" style="width: 100%; padding: 10px; background: #16a34a; color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Đồng ý & Sửa</button>
                    </form>
                    <button onclick="document.getElementById('reject-form').style.display='block'" style="flex: 1; padding: 10px; background: #f1f5f9; color: #991b1b; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Từ chối</button>
                </div>
                <div id="reject-form" style="display: none; margin-top: 15px;">
                    <form action="{{ route('track.confirm', $ticket->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="reject">
                        <textarea name="reason" placeholder="Lý do từ chối..." required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px;"></textarea>
                        <button type="submit" style="width: 100%; padding: 8px; background: #dc2626; color: white; border: none; border-radius: 8px;">Xác nhận từ chối</button>
                    </form>
                </div>
            </div>
            @endif

            @if(in_array($ticket->status, ['Mới tiếp nhận', 'Đang kiểm tra', 'Đang sửa', 'Chờ linh kiện']))
            <div style="margin-top: 20px; padding: 15px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px;">
                <p style="margin-top: 0; font-weight: 700; color: var(--primary);"><i class="fas fa-comment-dots"></i> Gửi lời nhắn cho Kỹ thuật viên</p>
                @if($ticket->customer_note)
                    <div style="font-size: 0.8rem; background: #fff; padding: 10px; border-radius: 8px; border: 1px solid #f1f5f9; margin-bottom: 15px;">
                        <span style="color: #64748b;">Lời nhắn cũ:</span> {{ $ticket->customer_note }}
                    </div>
                @endif
                <form action="{{ route('track.note', $ticket->id) }}" method="POST">
                    @csrf
                    <textarea name="note" placeholder="Bạn muốn nhắn gì thêm cho chúng tôi?..." required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; font-family: inherit; font-size: 0.85rem;"></textarea>
                    <button type="submit" style="width: 100%; padding: 10px; background: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Gửi lời nhắn</button>
                </form>
            </div>
            @endif

            @if($ticket->status == 'Hoàn thành' && !$ticket->rating)
            <div style="margin-top: 20px; padding: 15px; background: #f0fdf4; border: 1px solid #16a34a; border-radius: 12px; text-align: center;">
                <p style="margin-top: 0; font-weight: 700; color: #166534;">🌟 Đánh giá dịch vụ</p>
                <form action="{{ route('track.rate', $ticket->id) }}" method="POST">
                    @csrf
                    <div style="font-size: 1.5rem; color: #fbbf24; margin-bottom: 10px;">
                        @for($i=1; $i<=5; $i++)
                            <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" style="display: none;">
                            <label for="star{{ $i }}" style="cursor: pointer;" onclick="highlightStars({{ $i }})"><i class="far fa-star star-icon" data-index="{{ $i }}"></i></label>
                        @endfor
                    </div>
                    <textarea name="feedback" placeholder="Cảm nhận của bạn về chất lượng dịch vụ..." style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 10px; font-family: inherit; font-size: 0.85rem;"></textarea>
                    <button type="submit" style="width: 100%; padding: 10px; background: #16a34a; color: white; border: none; border-radius: 8px; font-weight: 700; cursor: pointer;">Gửi đánh giá</button>
                </form>
            </div>
            <script>
                function highlightStars(n) {
                    const stars = document.querySelectorAll('.star-icon');
                    stars.forEach((s) => {
                        let idx = parseInt(s.getAttribute('data-index'));
                        if (idx <= n) {
                            s.classList.remove('far');
                            s.classList.add('fas');
                        } else {
                            s.classList.remove('fas');
                            s.classList.add('far');
                        }
                    });
                }
            </script>
            @elseif($ticket->rating)
            <div style="margin-top: 20px; padding: 15px; background: #f0f9ff; border: 1px solid #0ea5e9; border-radius: 12px; text-align: center;">
                <p style="margin-top: 0; font-weight: 700; color: #0369a1;">✅ Cảm ơn bạn đã đánh giá!</p>
                <div style="color: #fbbf24; font-size: 1.2rem; margin-bottom: 5px;">
                    @for($i=1; $i<=5; $i++)
                        <i class="{{ $i <= $ticket->rating ? 'fas' : 'far' }} fa-star"></i>
                    @endfor
                </div>
                <p style="font-size: 0.85rem; font-style: italic;">"{{ $ticket->feedback_note }}"</p>
            </div>
            @endif
        </div>

        @if($history->isNotEmpty())
        <div class="card">
            <h4 style="margin-top: 0; margin-bottom: 15px;"><i class="fas fa-history"></i> Lịch sửa chữa thiết bị này</h4>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @foreach($history as $h)
                <div style="padding: 12px; border: 1px solid #f1f5f9; border-radius: 10px; display: flex; justify-content: space-between; align-items: center;">
                    <div>
                        <div style="font-weight: 700; font-size: 0.85rem;">{{ $h->ticket_code }}</div>
                        <div style="font-size: 0.75rem; color: #64748b;">{{ $h->received_date->format('d/m/Y') }} - {{ $h->description }}</div>
                    </div>
                    <div style="font-size: 0.75rem; font-weight: 600; color: var(--primary);">{{ $h->status }}</div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <a href="{{ route('track') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Tra cứu mã khác
        </a>
    </div>
</body>
</html>
