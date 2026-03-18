@extends('layouts.admin')

@section('title', 'Quản lý Khách hàng')
@section('page_title', 'Danh sách khách hàng')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Tìm kiếm & Quản lý</h3>
        <a href="{{ route('tech.customers.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus"></i> Thêm khách hàng mới
        </a>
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
@endsection
