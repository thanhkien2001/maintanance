@extends('layouts.admin')

@section('title', 'Tiếp nhận thiết bị mới')
@section('page_title', 'Tạo phiếu sửa chữa')

@section('content')
<div class="card" style="max-width: 800px; margin: 0 auto;">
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
</div>
@endsection
