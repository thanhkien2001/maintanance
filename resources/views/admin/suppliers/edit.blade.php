@extends('layouts.admin')

@section('title', 'Cập nhật Nhà cung cấp')
@section('page_title', 'Chỉnh sửa Nhà cung cấp')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 2rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
        <h3 style="font-weight: 700;">Nhà cung cấp: {{ $supplier->name }}</h3>
        <p style="color: var(--secondary);">Mọi thay đổi sẽ có hiệu lực ngay lập tức trong hệ thống.</p>
    </div>

    <form action="{{ route('admin.suppliers.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 1.25rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">Tên nhà cung cấp <span style="color: red;">*</span></label>
            <input type="text" name="name" value="{{ old('name', $supplier->name) }}" required 
                style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 1.25rem;">
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Người liên hệ</label>
                <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" 
                    style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
            </div>
            <div>
                <label style="display: block; font-weight: 600; margin-bottom: 6px;">Số điện thoại</label>
                <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" 
                    style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
            </div>
        </div>

        <div style="margin-bottom: 1.25rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">Email liên hệ</label>
            <input type="email" name="email" value="{{ old('email', $supplier->email) }}" 
                style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px;">
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 6px;">Địa chỉ / Ghi chú</label>
            <textarea name="address" rows="4" style="width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-family: inherit;">{{ old('address', $supplier->address) }}</textarea>
        </div>

        <div style="display: flex; gap: 12px; justify-content: flex-end; padding-top: 1rem; border-top: 1px solid #f1f5f9;">
            <a href="{{ route('admin.suppliers.index') }}" class="btn" style="background: #f1f5f9; color: var(--secondary); font-weight: 600;">Hủy</a>
            <button type="submit" class="btn btn-primary" style="padding: 10px 25px;">Lưu thay đổi</button>
        </div>
    </form>
</div>
@endsection
