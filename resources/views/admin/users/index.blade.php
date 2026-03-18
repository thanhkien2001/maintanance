@extends('layouts.admin')

@section('title', 'Quản lý nhân viên')
@section('page_title', 'Danh sách nhân viên')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Danh sách nhân viên</h3>
        <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm nhân viên mới
        </a>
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
                        <a href="{{ route('admin.users.edit', $user->id) }}" style="color: var(--primary); margin-right: 12px;"><i class="fas fa-edit"></i></a>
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
