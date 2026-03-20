@extends('layouts.admin')

@section('title', 'Quản lý Nhà cung cấp')
@section('page_title', 'Nhà cung cấp')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Danh sách đối tác cung ứng</h3>
        <button onclick="document.getElementById('add-supplier-modal').style.display='block'" class="btn btn-primary">
            <i class="fas fa-plus"></i> Thêm nhà cung cấp mới
        </button>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Tên nhà cung cấp</th>
                    <th>Liên hệ</th>
                    <th>Số điện thoại</th>
                    <th>Email</th>
                    <th>Linh kiện</th>
                    <th style="text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($suppliers as $supplier)
                <tr>
                    <td style="font-weight: 700;">{{ $supplier->name }}</td>
                    <td>{{ $supplier->contact_person ?? '---' }}</td>
                    <td>{{ $supplier->phone ?? '---' }}</td>
                    <td>{{ $supplier->email ?? '---' }}</td>
                    <td><span class="badge badge-info">{{ $supplier->parts_count }} mã</span></td>
                    <td style="text-align: right; display: flex; gap: 10px; justify-content: flex-end;">
                        <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" style="color: var(--primary);"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.suppliers.destroy', $supplier->id) }}" method="POST" onsubmit="return confirm('Xác nhận xóa nhà cung cấp này?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="border:none; background:none; color:#ef4444; cursor:pointer;"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
                @if($suppliers->isEmpty())
                <tr>
                    <td colspan="6" style="text-align: center; color: var(--secondary); padding: 50px;">Chưa có dữ liệu nhà cung cấp.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $suppliers->links() }}
    </div>
</div>

<!-- Modal Thêm Nhà cung cấp -->
<div id="add-supplier-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div class="card" style="max-width: 600px; margin: 50px auto;">
        <h3 style="margin-bottom: 20px;">Thêm nhà cung cấp mới</h3>
        <form action="{{ route('admin.suppliers.store') }}" method="POST">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Tên nhà cung cấp</label>
                    <input type="text" name="name" required style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Người liên hệ</label>
                    <input type="text" name="contact_person" placeholder="VD: Mr. Duy" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Số điện thoại</label>
                    <input type="text" name="phone" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Email</label>
                    <input type="email" name="email" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                </div>
            </div>
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 4px;">Địa chỉ / Ghi chú</label>
                <textarea name="address" rows="3" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; font-family: inherit;"></textarea>
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('add-supplier-modal').style.display = 'none'" class="btn" style="background: #f1f5f9;">Đóng</button>
                <button type="submit" class="btn btn-primary">Thêm đối tác</button>
            </div>
        </form>
    </div>
</div>
@endsection
