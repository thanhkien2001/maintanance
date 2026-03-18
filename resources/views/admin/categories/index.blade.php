@extends('layouts.admin')

@section('title', 'Quản lý danh mục')
@section('page_title', 'Danh mục thiết bị')

@section('content')
<div class="dashboard-grid" style="grid-template-columns: 2fr 1fr;">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 1.5rem;">Danh sách loại thiết bị</h3>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Tên danh mục</th>
                        <th>Số lượng thiết bị</th>
                        <th style="text-align: right;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $category)
                    <tr>
                        <td>#{{ $category->id }}</td>
                        <td style="font-weight: 600;">{{ $category->category_name }}</td>
                        <td>{{ $category->devices_count ?? 0 }} thiết bị</td>
                        <td style="text-align: right;">
                            <a href="#" style="color: var(--primary); margin-right: 12px;"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="color: #ef4444; border: none; background: none; cursor: pointer;" onclick="return confirm('Xóa danh mục này?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 1.5rem;">Thêm danh mục mới</h3>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-weight: 600; margin-bottom: 5px;">Tên danh mục</label>
                <input type="text" name="category_name" required placeholder="VD: Laptop, PC, Máy in..." style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
            </div>
            <button type="submit" class="btn btn-primary" style="width: 100%;">Thêm danh mục</button>
        </form>
    </div>
</div>
@endsection
