@extends('layouts.admin')

@section('title', 'Quản lý Khách hàng')
@section('page_title', 'Danh sách khách hàng')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Tìm kiếm & Quản lý</h3>
        <button onclick="document.getElementById('add-customer-modal').style.display='flex'" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Thêm khách hàng mới
        </button>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Họ tên</th>
                    <th>Số điện thoại</th>
                    <th>Email</th>
                    <th>Địa chỉ</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @foreach($customers as $customer)
                <tr>
                    <td style="font-weight: 600;">{{ $customer->name }}</td>
                    <td>{{ $customer->phone }}</td>
                    <td>{{ $customer->email }}</td>
                    <td>{{ Str::limit($customer->address, 30) }}</td>
                    <td>{{ $customer->created_at->format('d/m/Y') }}</td>
                    <td>
                        <a href="{{ route('tech.customers.edit', $customer->id) }}" style="color: var(--primary); margin-right: 10px;"><i class="fas fa-edit"></i></a>
                        <a href="#" style="color: var(--secondary);"><i class="fas fa-history"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1rem;">
        {{ $customers->links() }}
    </div>
</div>

<!-- Modal Thêm khách hàng -->
<div id="add-customer-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 600px; width: 90%; margin: 0; position: relative;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-weight: 700;">Đăng ký khách hàng mới</h3>
            <button type="button" onclick="document.getElementById('add-customer-modal').style.display='none'" style="background: none; border: none; font-size: 1.2rem; cursor: pointer; color: var(--secondary);"><i class="fas fa-times"></i></button>
        </div>
        <form action="{{ route('tech.customers.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Họ và tên <span style="color: red;">*</span></label>
                <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 1.5rem;">
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Số điện thoại <span style="color: red;">*</span></label>
                    <input type="text" name="phone" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email</label>
                    <input type="email" name="email" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
                </div>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Địa chỉ</label>
                <textarea name="address" rows="3" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;"></textarea>
            </div>

            <div style="text-align: right; gap: 10px; display: flex; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('add-customer-modal').style.display='none'" class="btn" style="background: #f1f5f9; color: var(--secondary);">Hủy</button>
                <button type="submit" class="btn btn-primary">Lưu khách hàng</button>
            </div>
        </form>
    </div>
</div>
@endsection
