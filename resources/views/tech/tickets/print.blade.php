<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Biên nhận {{ $ticket->ticket_code }}</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 13px; color: #333; line-height: 1.5; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .company-name { font-size: 20px; font-weight: bold; text-transform: uppercase; }
        .ticket-title { font-size: 18px; font-weight: bold; margin-top: 10px; }
        .info-section { margin-bottom: 20px; }
        .info-row { display: flex; justify-content: space-between; margin-bottom: 5px; border-bottom: 1px dotted #ccc; }
        .label { font-weight: bold; width: 150px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background: #f2f2f2; }
        .footer { margin-top: 50px; display: grid; grid-template-columns: 1fr 1fr; text-align: center; }
        .qr-section { text-align: center; margin-top: 30px; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="background: #fff3cd; padding: 10px; text-align: center; margin-bottom: 20px; border-radius: 8px;">
        Đang hiển thị chế độ in. Nhấn <b>Ctrl + P</b> nếu trình duyệt không tự hiện hộp thoại.
    </div>

    <div class="header">
        <div class="company-name">CÔNG TY TNHH CÔNG NGHỆ ALMUS TECH</div>
        <div>Địa chỉ: 123 Đường Công Nghệ, TP. Đà Nẵng</div>
        <div>Hotline: 0987.654.321 - Email: support@almus.tech</div>
        <div class="ticket-title">PHIẾU TIẾP NHẬN SỬA CHỮA</div>
        <div style="font-weight: bold;">Mã số: {{ $ticket->ticket_code }}</div>
    </div>

    <div class="info-section">
        <div class="info-row"><span class="label">Khách hàng:</span> <span>{{ $ticket->customer->name }}</span></div>
        <div class="info-row"><span class="label">Số điện thoại:</span> <span>{{ $ticket->customer->phone }}</span></div>
        <div class="info-row"><span class="label">Thiết bị:</span> <span>{{ $ticket->device->brand }} {{ $ticket->device->model }}</span></div>
        <div class="info-row"><span class="label">Số Serial:</span> <span>{{ $ticket->device->serial_number }}</span></div>
        <div class="info-row"><span class="label">Ngày nhận:</span> <span>{{ $ticket->received_date->format('d/m/Y H:i') }}</span></div>
        <div class="info-row"><span class="label">Trạng thái:</span> <span>{{ $ticket->status }}</span></div>
    </div>

    <div style="margin-top: 20px;">
        <strong>Mô tả tình trạng/lỗi:</strong>
        <p style="padding: 10px; border: 1px solid #ccc; border-radius: 4px;">{{ $ticket->description }}</p>
    </div>

    @if($ticket->details->count() > 0)
    <table>
        <thead>
            <tr>
                <th>STT</th>
                <th>Linh kiện / Dịch vụ</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ticket->details as $index => $detail)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $detail->part->part_name }}</td>
                <td>{{ $detail->quantity }}</td>
                <td>{{ number_format($detail->price_at_time) }}đ</td>
                <td>{{ number_format($detail->quantity * $detail->price_at_time) }}đ</td>
            </tr>
            @endforeach
            <tr>
                <td colspan="4" style="text-align: right; font-weight: bold;">TỔNG CỘNG:</td>
                <td style="font-weight: bold; color: red;">{{ number_format($ticket->total_price) }}đ</td>
            </tr>
        </tbody>
    </table>
    @endif

    <div class="qr-section">
        @php
            $trackingUrl = request()->getSchemeAndHttpHost() . route('track.search', ['ticket_code' => $ticket->ticket_code, 'phone' => $ticket->customer->phone], false);
        @endphp
        <div>{!! QrCode::size(120)->generate($trackingUrl) !!}</div>
        <p style="font-size: 11px;">Quét mã QR để theo dõi tiến độ sửa chữa trực tuyến</p>
    </div>

    <div class="footer">
        <div>
            <p><strong>KHÁCH HÀNG</strong></p>
            <p style="font-size: 11px; margin-top: 40px;">(Ký và ghi rõ họ tên)</p>
        </div>
        <div>
            <p><strong>NHÂN VIÊN TIẾP NHẬN</strong></p>
            <p style="font-size: 11px; margin-top: 40px;">(Ký và ghi rõ họ tên)</p>
        </div>
    </div>

    <div style="margin-top: 100px; text-align: center; font-style: italic; font-size: 11px;">
        * Quý khách vui lòng mang theo phiếu này khi đến nhận máy. <br>
        * ALMUS Tech cam kết bảo mật dữ liệu khách hàng trên thiết bị.
    </div>
</body>
</html>
