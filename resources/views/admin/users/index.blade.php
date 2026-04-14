@extends('layouts.admin')

@section('title', 'Quản lý nhân viên')
@section('page_title', 'Danh sách nhân viên')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Danh sách nhân viên</h3>
        <button onclick="document.getElementById('create-user-modal').style.display='block'" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm nhân viên mới
        </button>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Họ tên</th>
                    <th>Email</th>
                    <th>Số điện thoại</th>
                    <th>Vai trò</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td>#{{ $user->id }}</td>
                    <td style="font-weight: 600;">{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '---' }}</td>
                    <td>
                        <span class="badge {{ $user->role->role_name == 'Admin' ? 'badge-danger' : ($user->role->role_name == 'Quản lý' ? 'badge-warning' : 'badge-info') }}">
                            {{ $user->role->role_name }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $user->status == 'active' ? 'badge-success' : 'badge-secondary' }}">
                            {{ $user->status == 'active' ? 'Hoạt động' : 'Khóa' }}
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <a href="javascript:void(0)" onclick='openEditModal({!! $user->toJson() !!})' style="color: var(--primary); margin-right: 12px;"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="color: #ef4444; border: none; background: none; cursor: pointer;" onclick="return confirm('Bạn có chắc chắn muốn xóa?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $users->links() }}
    </div>
</div>
@endsection

<!-- Modal Thêm nhân viên -->
<div id="create-user-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; overflow-y: auto;">
    <div class="card" style="max-width: 500px; margin: 30px auto; position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-weight: 700; margin: 0;">Thêm nhân viên mới</h3>
            <button type="button" onclick="document.getElementById('create-user-modal').style.display='none'" style="background: none; border: none; font-size: 1.5rem; color: var(--secondary); cursor: pointer;">&times;</button>
        </div>
        
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Họ tên</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                @error('name', 'create') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                @error('email', 'create') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Mật khẩu</label>
                <input type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                @error('password', 'create') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Số điện thoại</label>
                <input type="text" name="phone" value="{{ old('phone') }}" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                @error('phone', 'create') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Vai trò</label>
                <select name="role_id" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->role_name }}</option>
                    @endforeach
                </select>
                @error('role_id', 'create') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('create-user-modal').style.display='none'" class="btn" style="background: #f1f5f9; color: var(--secondary);">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu thông tin</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Chỉnh sửa nhân viên -->
<div id="edit-user-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; overflow-y: auto;">
    <div class="card" style="max-width: 500px; margin: 30px auto; position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-weight: 700; margin: 0;">Chỉnh sửa nhân viên</h3>
            <button type="button" onclick="document.getElementById('edit-user-modal').style.display='none'" style="background: none; border: none; font-size: 1.5rem; color: var(--secondary); cursor: pointer;">&times;</button>
        </div>
        
        <form id="edit-user-form" action="" method="POST">
            @csrf
            @method('PUT')
            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Họ tên</label>
                <input type="text" name="name" id="edit-name" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                @error('name', 'edit') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Email</label>
                <input type="email" name="email" id="edit-email" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                @error('email', 'edit') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Mật khẩu (để trống nếu không đổi)</label>
                <input type="password" name="password" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                @error('password', 'edit') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Số điện thoại</label>
                <input type="text" name="phone" id="edit-phone" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                @error('phone', 'edit') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Vai trò</label>
                <select name="role_id" id="edit-role" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->role_name }}</option>
                    @endforeach
                </select>
                @error('role_id', 'edit') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Trạng thái</label>
                <select name="status" id="edit-status" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                    <option value="active">Đang hoạt động</option>
                    <option value="inactive">Đã khóa</option>
                </select>
                @error('status', 'edit') <small style="color: #ef4444;">{{ $message }}</small> @enderror
            </div>

            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('edit-user-modal').style.display='none'" class="btn" style="background: #f1f5f9; color: var(--secondary);">Hủy</button>
                <button type="submit" class="btn btn-primary">Cập nhật</button>
            </div>
        </form>
    </div>
</div>

<script>
    // Close modal when clicking outside
    window.onclick = function(event) {
        let createModal = document.getElementById('create-user-modal');
        let editModal = document.getElementById('edit-user-modal');
        if (event.target == createModal) createModal.style.display = "none";
        if (event.target == editModal) editModal.style.display = "none";
    }

    // Function to open edit modal and populate data
    function openEditModal(user) {
        const form = document.getElementById('edit-user-form');
        form.action = `/admin/users/${user.id}`;
        
        document.getElementById('edit-name').value = user.name;
        document.getElementById('edit-email').value = user.email;
        document.getElementById('edit-phone').value = user.phone || '';
        document.getElementById('edit-role').value = user.role_id;
        document.getElementById('edit-status').value = user.status;
        
        document.getElementById('edit-user-modal').style.display = 'block';
    }

    // Auto open modal if there are validation errors
    @if($errors->hasBag('create'))
        document.getElementById('create-user-modal').style.display = 'block';
    @endif
    @if($errors->hasBag('edit'))
        // If it's edit, we might need a way to know which user was being edited
        // For simplicity, we just show the modal, but better would be to have user ID in session
        document.getElementById('edit-user-modal').style.display = 'block';
    @endif
</script>
