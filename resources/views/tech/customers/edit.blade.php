@extends('layouts.admin')

@section('title', 'Sửa Khách hàng')
@section('page_title', 'Cập nhật thông tin khách hàng')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <form action="{{ route('tech.customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Họ và tên <span style="color: red;">*</span></label>
            <input type="text" name="name" value="{{ $customer->name }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 1.5rem;">
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Số điện thoại <span style="color: red;">*</span></label>
                <input type="text" name="phone" value="{{ $customer->phone }}" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email</label>
                <input type="email" name="email" value="{{ $customer->email }}" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 8px; font-weight: 600;">Địa chỉ</label>
            <textarea name="address" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">{{ $customer->address }}</textarea>
        </div>

        <div style="text-align: right; gap: 10px; display: flex; justify-content: flex-end;">
            <a href="{{ route('tech.customers.index') }}" class="btn" style="background: #f1f5f9; color: var(--secondary);">Hủy</a>
            <button type="submit" class="btn btn-primary">Cập nhật thông tin</button>
        </div>
    </form>
</div>
@endsection
