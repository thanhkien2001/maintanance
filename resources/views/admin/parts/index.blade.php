@extends('layouts.admin')

@section('title', 'Quản lý kho linh kiện')
@section('page_title', 'Kho linh kiện')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Danh sách linh kiện</h3>
        <a href="#" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nhập linh kiện mới
        </a>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Mã code</th>
                    <th>Tên linh kiện</th>
                    <th>Đơn giá</th>
                    <th>Tồn kho</th>
                    <th>Đơn vị</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($parts as $part)
                <tr>
                    <td style="font-weight: 600;">{{ $part->part_code }}</td>
                    <td>{{ $part->part_name }}</td>
                    <td>{{ number_format($part->price) }}đ</td>
                    <td style="font-weight: 700; color: {{ $part->stock < 15 ? '#ef4444' : 'inherit' }}">
                        {{ $part->stock }}
                    </td>
                    <td>{{ $part->unit }}</td>
                    <td>
                        @if($part->stock <= 0)
                            <span class="badge badge-danger">Hết hàng</span>
                        @elseif($part->stock < 15)
                            <span class="badge badge-warning">Sắp hết</span>
                        @else
                            <span class="badge badge-success">Sẵn hàng</span>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        <a href="#" style="color: var(--primary); margin-right: 12px;"><i class="fas fa-edit"></i></a>
                        <a href="#" style="color: var(--secondary);"><i class="fas fa-history"></i></a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $parts->links() }}
    </div>
</div>
@endsection
