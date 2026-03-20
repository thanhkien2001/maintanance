@extends('layouts.admin')

@section('title', 'Cập nhật linh kiện')
@section('page_title', 'Chỉnh sửa linh kiện')

@section('content')
<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Linh kiện: {{ $part->part_name }}</h3>
    </div>

    <form action="{{ route('admin.parts.update', $part->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Mã linh kiện (Part Code)</label>
            <input type="text" name="part_code" value="{{ old('part_code', $part->part_code) }}" required 
                style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
            @error('part_code') <small style="color: red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Nhà cung cấp</label>
            <select name="supplier_id" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
                <option value="">-- Chọn NCC (tùy chọn) --</option>
                @foreach($suppliers as $supplier)
                    <option value="{{ $supplier->id }}" @selected($part->supplier_id == $supplier->id)>{{ $supplier->name }}</option>
                @endforeach
            </select>
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Tên linh kiện</label>
            <input type="text" name="part_name" value="{{ old('part_name', $part->part_name) }}" required 
                style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
            @error('part_name') <small style="color: red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Đơn giá (VNĐ)</label>
            <input type="text" name="price" value="{{ old('price', number_format($part->price, 0, '.', ',')) }}" required 
                class="mask-money"
                style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
            @error('price') <small style="color: red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 1rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Tồn kho hiện tại</label>
            <input type="number" name="stock" value="{{ old('stock', $part->stock) }}" required 
                style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
            @error('stock') <small style="color: red;">{{ $message }}</small> @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; font-weight: 600; margin-bottom: 5px;">Đơn vị tính</label>
            <input type="text" name="unit" value="{{ old('unit', $part->unit) }}" placeholder="Bộ, Cái, Gói..." 
                style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px;">
        </div>

        <div style="display: flex; gap: 10px; justify-content: flex-end;">
            <a href="{{ route('admin.parts.index') }}" class="btn" style="background: #f1f5f9; color: var(--secondary);">Hủy</a>
            <button type="submit" class="btn btn-primary">Cập nhật linh kiện</button>
        </div>
    </form>
</div>
@endsection
