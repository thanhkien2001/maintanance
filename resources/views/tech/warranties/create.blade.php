@extends('layouts.admin')

@section('title', 'Tạo phiếu bảo hành')
@section('page_title', 'Tiếp nhận bảo hành')

@section('styles')
<style>
    .form-section {
        margin-bottom: 2rem;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 1.5rem;
    }
    .form-section:last-of-type { border-bottom: none; }
    .form-section h3 { font-weight: 700; color: var(--primary); margin-bottom: 1rem; }
    .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
    .form-group { display: flex; flex-direction: column; gap: 5px; }
    .form-group label { font-weight: 600; font-size: 0.9rem; }
    .form-group input, .form-group select, .form-group textarea {
        width: 100%; padding: 10px 12px; border: 1px solid #e2e8f0; border-radius: 8px;
        font-size: 0.95rem; font-family: inherit;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
        outline: none; border-color: var(--primary); box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
    }

    /* Warranty Check Widget */
    #warranty-check-result {
        display: none; margin-top: 1rem; padding: 1rem;
        border-radius: 10px; border: 1px solid #e2e8f0;
    }
    #warranty-check-result.valid   { background: #f0fdf4; border-color: #86efac; }
    #warranty-check-result.invalid { background: #fef2f2; border-color: #fca5a5; }
    #warranty-check-result.notfound{ background: #fff7ed; border-color: #fbbf24; }
</style>
@endsection

@section('content')
<div style="max-width: 860px; margin: 0 auto;">
    {{-- Warranty Check Widget --}}
    <div class="card" style="border-left: 4px solid #7c3aed; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700; color: #7c3aed; margin-bottom: 1rem;">
            <i class="fas fa-shield-alt"></i> Kiểm tra bảo hành theo Serial
        </h3>
        <p style="color: var(--secondary); font-size: 0.9rem; margin-bottom: 1rem;">
            Nhập số serial để tự động kiểm tra thiết bị còn trong thời hạn bảo hành không.
        </p>
        <div style="display: flex; gap: 0.75rem;">
            <input type="text" id="check-serial" placeholder="Nhập số serial thiết bị..."
                style="flex: 1; padding: 10px 14px; border: 1.5px solid #c4b5fd; border-radius: 8px; font-size: 0.95rem;">
            <button onclick="checkWarranty()" class="btn" style="background: #7c3aed; color: white; padding: 10px 20px;">
                <i class="fas fa-search"></i> Kiểm tra
            </button>
        </div>
        <div id="warranty-check-result"></div>
    </div>

    {{-- Tạo phiếu form --}}
    <div class="card">
        <form action="{{ route('tech.warranties.store') }}" method="POST">
            @csrf

            {{-- Section 1: Customer --}}
            <div class="form-section">
                <h3><i class="fas fa-user"></i> 1. Thông tin khách hàng</h3>
                <div class="form-group">
                    <label>Chọn khách hàng <span style="color:red">*</span></label>
                    <select name="customer_id" id="cust_select" required>
                        <option value="">-- Chọn khách hàng --</option>
                        @foreach($customers as $c)
                            <option value="{{ $c->id }}" {{ old('customer_id') == $c->id ? 'selected' : '' }}>
                                {{ $c->name }} ({{ $c->phone }})
                            </option>
                        @endforeach
                    </select>
                    <p style="font-size: 0.82rem; color: var(--secondary); margin-top: 4px;">
                        Chưa có? <a href="{{ route('tech.customers.create') }}" style="color: var(--primary); font-weight: 600;">Thêm khách hàng mới</a>
                    </p>
                    @error('customer_id')<span style="color:red;font-size:0.85rem">{{ $message }}</span>@enderror
                </div>
            </div>

            {{-- Section 2: Device --}}
            <div class="form-section">
                <h3><i class="fas fa-laptop"></i> 2. Thông tin thiết bị</h3>
                <div class="form-grid" style="margin-bottom: 1rem;">
                    <div class="form-group">
                        <label>Số Serial (S/N) <span style="color:red">*</span></label>
                        <input type="text" name="serial_number" id="serial_number" value="{{ old('serial_number') }}" required placeholder="Mã định danh thiết bị">
                        @error('serial_number')<span style="color:red;font-size:0.85rem">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label>Loại thiết bị <span style="color:red">*</span></label>
                        <select name="category_id" required>
                            <option value="">-- Chọn loại --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->category_name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<span style="color:red;font-size:0.85rem">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label>Hãng sản xuất <span style="color:red">*</span></label>
                        <input type="text" name="brand" value="{{ old('brand') }}" required placeholder="Dell, HP, Asus...">
                        @error('brand')<span style="color:red;font-size:0.85rem">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label>Model <span style="color:red">*</span></label>
                        <input type="text" name="model" value="{{ old('model') }}" required placeholder="Latitude E7470...">
                        @error('model')<span style="color:red;font-size:0.85rem">{{ $message }}</span>@enderror
                    </div>
                </div>
            </div>

            {{-- Section 3: Warranty --}}
            <div class="form-section">
                <h3><i class="fas fa-calendar-check"></i> 3. Thông tin bảo hành</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label>Ngày mua (nếu có)</label>
                        <input type="date" name="purchase_date" value="{{ old('purchase_date') }}">
                        <span style="font-size: 0.8rem; color: var(--secondary);">Để trống nếu không có hóa đơn mua hàng</span>
                    </div>
                    <div class="form-group">
                        <label>Thời hạn bảo hành (tháng) <span style="color:red">*</span></label>
                        <input type="number" name="warranty_months" value="{{ old('warranty_months', 12) }}" min="1" max="120" required>
                        @error('warranty_months')<span style="color:red;font-size:0.85rem">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group" style="grid-column: span 2;">
                        <label>Phân công kỹ thuật viên</label>
                        <select name="technician_id">
                            <option value="">-- Chưa phân công --</option>
                            @foreach($technicians as $t)
                                <option value="{{ $t->id }}" {{ old('technician_id') == $t->id ? 'selected' : '' }}>
                                    {{ $t->name }} ({{ $t->role->role_name }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Section 4: Complaint --}}
            <div class="form-section">
                <h3><i class="fas fa-exclamation-triangle"></i> 4. Mô tả lỗi từ khách hàng</h3>
                <div class="form-group">
                    <label>Lỗi khách báo <span style="color:red">*</span></label>
                    <textarea name="customer_complaint" rows="4" required placeholder="Máy không khởi động, màn hình bị sọc, pin chai...">{{ old('customer_complaint') }}</textarea>
                    @error('customer_complaint')<span style="color:red;font-size:0.85rem">{{ $message }}</span>@enderror
                </div>
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <a href="{{ route('tech.warranties.index') }}" class="btn" style="background: #f1f5f9; color: var(--secondary);">Quay lại</a>
                <button type="submit" class="btn btn-primary" style="padding: 12px 30px;">
                    <i class="fas fa-shield-alt"></i> Tạo phiếu bảo hành
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
function checkWarranty() {
    const serial = document.getElementById('check-serial').value.trim();
    if (!serial) { alert('Vui lòng nhập số serial!'); return; }

    const resultEl = document.getElementById('warranty-check-result');
    resultEl.style.display = 'block';
    resultEl.className = '';
    resultEl.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Đang kiểm tra...';

    fetch(`{{ route('tech.check-warranty') }}?serial_number=${encodeURIComponent(serial)}`)
        .then(r => r.json())
        .then(data => {
            if (!data.found) {
                resultEl.className = 'notfound';
                resultEl.innerHTML = `<i class="fas fa-exclamation-triangle" style="color:#f59e0b"></i> 
                    <strong>Không tìm thấy</strong>: ${data.message}`;
                return;
            }
            const d = data.device;
            resultEl.className = data.is_warranty ? 'valid' : 'invalid';
            resultEl.innerHTML = `
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.75rem;">
                    <strong style="font-size:1rem;">${d.brand} ${d.model}</strong>
                    <span style="font-weight:700; font-size:0.95rem;">${data.message}</span>
                </div>
                <div style="font-size:0.85rem; color:#64748b; display:grid; grid-template-columns:1fr 1fr; gap:4px;">
                    <div>Serial: <strong>${d.serial_number}</strong></div>
                    <div>Loại: <strong>${d.category ?? 'N/A'}</strong></div>
                    <div>Chủ sở hữu: <strong>${d.customer ?? 'Chưa đăng ký'}</strong></div>
                    <div>Ngày hết BH: <strong>${data.warranty_end ?? '—'}</strong></div>
                </div>
                <div style="margin-top: 0.75rem;">
                    <button type="button" onclick="fillSerial('${d.serial_number}','${d.brand}','${d.model}')" 
                        class="btn btn-primary" style="padding:6px 14px; font-size:0.85rem;">
                        <i class="fas fa-arrow-down"></i> Dùng thông tin này vào phiếu
                    </button>
                </div>`;
        })
        .catch(() => {
            resultEl.className = 'notfound';
            resultEl.innerHTML = '<i class="fas fa-times-circle" style="color:red"></i> Lỗi kết nối. Vui lòng thử lại.';
        });
}

function fillSerial(serial, brand, model) {
    document.getElementById('serial_number').value = serial;
    document.querySelector('[name=brand]').value = brand;
    document.querySelector('[name=model]').value = model;
    document.getElementById('serial_number').scrollIntoView({ behavior: 'smooth' });
}

// Auto fill serial from check widget
document.getElementById('check-serial').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') { e.preventDefault(); checkWarranty(); }
});
</script>
@endsection
