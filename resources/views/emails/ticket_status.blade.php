<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #eee; border-radius: 10px; }
        .header { background: #2563eb; color: white; padding: 15px; text-align: center; border-radius: 8px 8px 0 0; }
        .content { padding: 20px; }
        .btn { display: inline-block; padding: 10px 20px; background: #2563eb; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .footer { font-size: 0.8rem; color: #777; margin-top: 20px; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Hệ thống sửa chữa ALMUS Tech</h2>
        </div>
        <div class="content">
            <p>Xin chào quý khách,</p>
            <p>{{ $messageText }}</p>
            <p><strong>Mã phiếu:</strong> {{ $ticket->ticket_code }}</p>
            <p><strong>Trạng thái hiện tại:</strong> {{ $ticket->status }}</p>
            <p>Để biết thêm chi tiết, quý khách có thể tra cứu tại:</p>
            <p style="text-align: center;">
                <a href="{{ route('track', ['ticket_code' => $ticket->ticket_code]) }}" class="btn">Tra cứu ngay</a>
            </p>
        </div>
        <div class="footer">
            &copy; 2024 ALMUS Technology. Mọi thắc mắc vui lòng liên hệ hotline 1900 xxxx.
        </div>
    </div>
</body>
</html>
