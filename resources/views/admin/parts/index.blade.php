@extends('layouts.admin')

@section('title', 'Quản lý kho linh kiện')
@section('page_title', 'Kho linh kiện')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Danh sách linh kiện</h3>
        <button onclick="document.getElementById('add-part-modal').style.display='block'" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nhập linh kiện mới
        </button>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Mã code</th>
                    <th>Tên linh kiện</th>
                    <th>Nhà cung cấp</th>
                    <th>Đơn giá</th>
                    <th>Tồn kho</th>
                    <th>Trạng thái</th>
                    <th style="text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($parts as $part)
                <tr>
                    <td style="font-weight: 600;">{{ $part->part_code }}</td>
                    <td>{{ $part->part_name }}</td>
                    <td><span style="font-size: 0.85rem; color: var(--secondary);">{{ $part->supplier->name ?? '---' }}</span></td>
                    <td>{{ number_format($part->price, 0, ',', '.') }}đ</td>
                    <td style="font-weight: 700; color: {{ $part->stock < 5 ? '#ef4444' : 'inherit' }}">
                        {{ $part->stock }} {{ $part->unit }}
                    </td>
                    <td>
                        @if($part->stock <= 0)
                            <span class="badge badge-danger">Hết hàng</span>
                        @elseif($part->stock < 5)
                            <span class="badge badge-warning">Cảnh báo hết</span>
                        @else
                            <span class="badge badge-success">Sẵn hàng</span>
                        @endif
                    </td>
                    <td style="text-align: right; display: flex; gap: 10px; justify-content: flex-end;">
                        <a href="{{ route('admin.parts.edit', $part->id) }}" style="color: var(--primary);"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.parts.destroy', $part->id) }}" method="POST" onsubmit="return confirm('Xác nhận xóa linh kiện này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border:none; background:none; color:#ef4444; cursor:pointer;"><i class="fas fa-trash"></i></button>
                        </form>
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

<!-- Modal Thêm linh kiện -->
<div id="add-part-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div class="card" style="max-width: 500px; margin: 50px auto;">
        <h3 style="margin-bottom: 20px;">Thêm linh kiện mới</h3>
        <form action="{{ route('admin.parts.store') }}" method="POST">
            @csrf
            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Mã linh kiện</label>
                <input type="text" name="part_code" required style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>
            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Tên linh kiện</label>
                <input type="text" name="part_name" required style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>
            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Nhà cung cấp</label>
                <select name="supplier_id" style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px;">
                    <option value="">-- Chọn NCC (tùy chọn) --</option>
                    @foreach($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom: 12px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Giá nhập (VNĐ)</label>
                <input type="number" name="price" required style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px;">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Tồn kho</label>
                    <input type="number" name="stock" required style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Đơn vị</label>
                    <input type="text" name="unit" placeholder="Cái, Bộ.." style="width: 100%; padding: 8px; border: 1px solid #e2e8f0; border-radius: 6px;">
                </div>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('add-part-modal').style.display = 'none'" class="btn" style="background: #f1f5f9;">Đóng</button>
                <button type="submit" class="btn btn-primary">Thêm vào kho</button>
            </div>
        </form>
    </div>
</div>
@endsection
