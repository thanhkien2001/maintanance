@extends('layouts.admin')

@section('title', 'Tiếp nhận thiết bị mới')
@section('page_title', 'Tạo phiếu sửa chữa')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    {{-- Warranty Check Widget --}}
    <div class="card" style="border-left: 4px solid #7c3aed; margin-bottom: 1.5rem;">
        <h4 style="font-weight: 700; color: #7c3aed; margin-bottom: 0.5rem;">
            <i class="fas fa-shield-alt"></i> Kiểm tra bảo hành nhanh
        </h4>
        <div style="display: flex; gap: 0.75rem; margin-top: 1rem;">
            <input type="text" id="check-serial" placeholder="Nhập số serial thiết bị..."
                style="flex: 1; padding: 10px 14px; border: 1.5px solid #c4b5fd; border-radius: 8px; font-size: 0.95rem;">
            <button type="button" onclick="checkTicketWarranty()" class="btn" style="background: #7c3aed; color: white;">
                Kiểm tra
            </button>
        </div>
        <div id="warranty-check-result" style="display: none; margin-top: 1rem; padding: 1rem; border-radius: 8px;"></div>
    </div>

    <div class="card">
        <form action="{{ route('tech.tickets.store') }}" method="POST">
            @csrf
        
        <div style="margin-bottom: 2rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
            <h3 style="font-weight: 700; color: var(--primary);">1. Thông tin khách hàng</h3>
            <div style="margin-top: 1rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Chọn khách hàng</label>
                <select name="customer_id" id="customer_select" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid #e2e8f0; font-size: 1rem;">
                    <option value="">-- Chọn khách hàng --</option>
                    @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->name }} ({{ $customer->phone }})</option>
                    @endforeach
                </select>
                <p style="margin-top: 8px; font-size: 0.85rem; color: var(--secondary);">Khách hàng mới? <a href="{{ route('tech.customers.create') }}" style="color: var(--primary); font-weight: 600;">Thêm khách hàng tại đây</a></p>
            </div>
        </div>

        <div style="margin-bottom: 2rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
            <h3 style="font-weight: 700; color: var(--primary);">2. Thông tin thiết bị</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 1rem;">
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Hãng sản xuất</label>
                    <input type="text" name="brand" required placeholder="VD: Dell, HP, Asus..." style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Model</label>
                    <input type="text" name="model" required placeholder="VD: Latitude E7470..." style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Số Serial (S/N)</label>
                    <input type="text" name="serial_number" required placeholder="Mã định danh thiết bị" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-weight: 600; margin-bottom: 5px;">Loại thiết bị</label>
                    <select name="category_id" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div style="margin-bottom: 2rem;">
            <h3 style="font-weight: 700; color: var(--primary);">3. Chẩn đoán ban đầu</h3>
            <div style="margin-top: 1rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Mô tả lỗi</label>
                <textarea name="description" rows="4" required placeholder="Khách báo máy không lên nguồn, màn hình bị sọc..." style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 8px; font-family: inherit;"></textarea>
            </div>
        </div>

        <div style="display: flex; gap: 10px; justify-content: flex-end;">
            <a href="{{ route('tech.tickets.index') }}" class="btn" style="background: #f1f5f9; color: var(--secondary);">Quay lại</a>
            <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">
                <i class="fas fa-save"></i> Tạo phiếu & In biên nhận
            </button>
        </div>
    </form>
@section('scripts')
<script>
function checkTicketWarranty() {
    const serial = document.getElementById('check-serial').value.trim();
    if (!serial) { alert('Vui lòng nhập serial!'); return; }

    const res = document.getElementById('warranty-check-result');
    res.style.display = 'block';
    res.style.background = '#f8fafc';
    res.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang truy vấn...';

    fetch(`{{ route('tech.check-warranty') }}?serial_number=${encodeURIComponent(serial)}`)
        .then(r => r.json())
        .then(data => {
            if (!data.found) {
                res.style.background = '#fff7ed';
                res.innerHTML = `<i class="fas fa-exclamation-triangle" style="color:#f59e0b"></i> ${data.message} <br> <small>Bạn có thể tiếp tục nhập thủ công bên dưới.</small>`;
            } else {
                res.style.background = data.is_warranty ? '#f0fdf4' : '#fef2f2';
                res.innerHTML = `
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <strong>${data.message}</strong>
                        <button type="button" onclick="fillTicketData('${data.device.serial_number}','${data.device.brand}','${data.device.model}')" class="btn" style="background:#fff; border:1px solid #7c3aed; color:#7c3aed; padding:4px 10px; font-size:0.8rem;">Dùng thông tin này</button>
                    </div>
                    <small style="display:block; margin-top:5px; color:#64748b;">Khách hàng: ${data.device.customer} | Loại: ${data.device.category}</small>
                `;
            }
        });
}

function fillTicketData(sn, brand, model) {
    document.querySelector('input[name="serial_number"]').value = sn;
    document.querySelector('input[name="brand"]').value = brand;
    document.querySelector('input[name="model"]').value = model;
}
</script>
@endsection
@endsection

