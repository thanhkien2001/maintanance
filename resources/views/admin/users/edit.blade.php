@extends('layouts.admin')

@section('title', 'Cập nhật nhân viên')
@section('page_title', 'Chỉnh sửa nhân viên')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Thông tin nhân viên: {{ $user->name }}</h3>
    </div>

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Họ tên</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
            @error('name') <small style="color: red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Email</label>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
            @error('email') <small style="color: red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Mật khẩu (để trống nếu không đổi)</label>
            <input type="password" name="password" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
            @error('password') <small style="color: red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Số điện thoại</label>
            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
            @error('phone') <small style="color: red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Vai trò</label>
            <select name="role_id" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                @foreach($roles as $role)
                    <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->role_name }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Trạng thái</label>
            <select name="status" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                <option value="active" {{ $user->status == 'active' ? 'selected' : '' }}>Đang hoạt động</option>
                <option value="inactive" {{ $user->status == 'inactive' ? 'selected' : '' }}>Đã khóa</option>
            </select>
        </div>

        <div style="display: flex; gap: 10px; justify-content: flex-end;">
            <a href="{{ route('admin.users.index') }}" class="btn" style="background: #f1f5f9; color: var(--secondary);">Hủy</a>
            <button type="submit" class="btn btn-primary">Cập nhật</button>
        </div>
    </form>
</div>
@endsection
