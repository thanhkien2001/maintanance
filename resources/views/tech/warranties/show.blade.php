@extends('layouts.admin')

@section('title', 'Chi tiết phiếu ' . $warranty->card_code)
@section('page_title', 'Chi tiết bảo hành')

@section('styles')
<style>
    .wc-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 1.5rem; margin-bottom: 2rem; }
    .info-label { font-size: 0.8rem; color: var(--secondary); margin-bottom: 2px; }
    .info-value { font-weight: 600; margin-bottom: 12px; }
    .section-title { font-weight: 700; border-left: 4px solid var(--primary); padding-left: 10px; margin-bottom: 1rem; }
    .wc-badge-valid   { background: #dcfce7; color: #166534; padding: 6px 14px; border-radius: 99px; font-weight: 700; }
    .wc-badge-expired { background: #fee2e2; color: #991b1b; padding: 6px 14px; border-radius: 99px; font-weight: 700; }
    @media (max-width: 768px) { .wc-grid { grid-template-columns: 1fr; } }
</style>
@endsection

@section('content')
<div style="margin-bottom: 1rem;">
    <a href="{{ route('tech.warranties.index') }}" style="color: var(--secondary); text-decoration: none; font-size: 0.9rem;">
        <i class="fas fa-arrow-left"></i> Quay lại danh sách
    </a>
</div>

<div class="wc-grid">
    {{-- Left: Main Info --}}
    <div>
        <div class="card" style="margin-bottom: 1.5rem;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem; margin-bottom: 1.5rem;">
                <div>
                    <h2 style="font-weight: 800; color: #7c3aed; letter-spacing: -0.5px;">{{ $warranty->card_code }}</h2>
                    <p style="color: var(--secondary); font-size: 0.9rem; margin-top: 4px;">
                        Tiếp nhận: {{ $warranty->received_date->format('d/m/Y H:i') }}
                        bởi <strong>{{ $warranty->receiver->name }}</strong>
                    </p>
                </div>
                <div style="text-align: right;">
                    @php
                        $badgeClass = match($warranty->status) {
                            'Hoàn thành', 'Đã trả khách' => 'badge-success',
                            'Đang sửa BH', 'Đang kiểm tra' => 'badge-warning',
                            'Chờ linh kiện' => 'badge-danger',
                            default => 'badge-info',
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}" style="font-size: 1rem; padding: 6px 16px;">{{ $warranty->status }}</span>
                    <br>
                    @if($warranty->isWarrantyValid())
                        <span class="wc-badge-valid" style="font-size: 0.8rem; margin-top: 6px; display: inline-block;">
                            <i class="fas fa-shield-alt"></i> Còn bảo hành
                        </span>
                    @else
                        <span class="wc-badge-expired" style="font-size: 0.8rem; margin-top: 6px; display: inline-block;">
                            <i class="fas fa-times-circle"></i> Hết bảo hành
                        </span>
                    @endif
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                <div>
                    <h4 class="section-title">Khách hàng</h4>
                    <div class="info-label">Họ tên</div>
                    <div class="info-value">{{ $warranty->customer->name }}</div>
                    <div class="info-label">Số điện thoại</div>
                    <div class="info-value">{{ $warranty->customer->phone }}</div>
                    <div class="info-label">Email</div>
                    <div class="info-value">{{ $warranty->customer->email ?? '—' }}</div>
                </div>
                <div>
                    <h4 class="section-title">Thiết bị</h4>
                    <div class="info-label">Hãng – Model</div>
                    <div class="info-value">{{ $warranty->device->brand }} {{ $warranty->device->model }}</div>
                    <div class="info-label">Số Serial</div>
                    <div class="info-value" style="font-family: monospace; background: #f8fafc; padding: 4px 8px; border-radius: 6px; display: inline-block;">
                        {{ $warranty->device->serial_number }}
                    </div>
                    <div class="info-label" style="margin-top: 8px;">Loại thiết bị</div>
                    <div class="info-value">{{ $warranty->device->category->category_name ?? '—' }}</div>
                </div>
            </div>

            {{-- Warranty Period --}}
            <div style="margin-top: 1rem; padding: 1rem; background: {{ $warranty->isWarrantyValid() ? '#f0fdf4' : '#fef2f2' }}; border-radius: 10px; border: 1px solid {{ $warranty->isWarrantyValid() ? '#86efac' : '#fca5a5' }};">
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem; text-align: center;">
                    <div>
                        <div class="info-label">Ngày mua</div>
                        <div style="font-weight: 700;">{{ $warranty->purchase_date?->format('d/m/Y') ?? '—' }}</div>
                    </div>
                    <div>
                        <div class="info-label">Bắt đầu BH</div>
                        <div style="font-weight: 700;">{{ $warranty->warranty_start->format('d/m/Y') }}</div>
                    </div>
                    <div>
                        <div class="info-label">Hết hạn BH</div>
                        <div style="font-weight: 700; color: {{ $warranty->isWarrantyValid() ? '#166534' : '#991b1b' }};">
                            {{ $warranty->warranty_end->format('d/m/Y') }}
                            @if($warranty->isWarrantyValid())
                                <br><small style="font-weight: 400;">(còn {{ $warranty->daysRemaining() }} ngày)</small>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Customer Complaint --}}
            <div style="margin-top: 1.5rem; padding: 1rem; background: #fffbeb; border-radius: 8px; border-left: 4px solid #f59e0b;">
                <div class="info-label" style="color: #92400e;">Lỗi khách hàng phản ánh</div>
                <div style="font-weight: 500; margin-top: 4px;">{{ $warranty->customer_complaint }}</div>
            </div>
        </div>

        {{-- Technician Note --}}
        <div class="card">
            <h4 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-wrench" style="color: var(--primary);"></i> Ghi chú kỹ thuật</h4>
            <form action="{{ route('tech.warranties.update', $warranty->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div style="margin-bottom: 1rem;">
                    <label class="info-label">Ghi chú của kỹ thuật viên</label>
                    <textarea name="technician_note" rows="4" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; font-family: inherit; margin-top: 4px;" placeholder="Nguyên nhân, hướng xử lý...">{{ $warranty->technician_note }}</textarea>
                </div>
                <div style="margin-bottom: 1rem;">
                    <label class="info-label">Kết quả xử lý</label>
                    <input type="text" name="resolution" value="{{ $warranty->resolution }}"
                        style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; margin-top: 4px;"
                        placeholder="Đã thay thế linh kiện X, cập nhật firmware...">
                </div>
                <div style="margin-bottom: 1rem;">
                    <label class="info-label">Phân công kỹ thuật viên</label>
                    <select name="technician_id" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; margin-top: 4px;">
                        <option value="">-- Chưa phân công --</option>
                        @foreach($technicians as $t)
                            <option value="{{ $t->id }}" {{ $warranty->technician_id == $t->id ? 'selected' : '' }}>
                                {{ $t->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu ghi chú</button>
            </form>
        </div>
    </div>

    {{-- Right: Actions --}}
    <div>
        {{-- Status Update --}}
        <div class="card" style="margin-bottom: 1.5rem;">
            <h4 style="font-weight: 700; margin-bottom: 1rem;"><i class="fas fa-sync-alt" style="color: var(--primary);"></i> Cập nhật trạng thái</h4>
            <form action="{{ route('tech.warranties.update-status', $warranty->id) }}" method="POST">
                @csrf
                <select name="status" style="width: 100%; padding: 10px; border: 1px solid #e2e8f0; border-radius: 8px; margin-bottom: 1rem;">
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" {{ $warranty->status == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-save"></i> Cập nhật
                </button>
            </form>
        </div>

        {{-- Quick Info --}}
        <div class="card" style="margin-bottom: 1.5rem;">
            <h4 style="font-weight: 700; margin-bottom: 1rem;">Thông tin nhanh</h4>
            <div class="info-label">Người tiếp nhận</div>
            <div class="info-value">{{ $warranty->receiver->name }}</div>
            <div class="info-label">Kỹ thuật viên</div>
            <div class="info-value">{{ $warranty->technician?->name ?? 'Chưa phân công' }}</div>
            <div class="info-label">Nguồn xác nhận BH</div>
            <div class="info-value">
                @switch($warranty->warranty_source)
                    @case('purchase_date') 📅 Theo ngày mua @break
                    @case('policy') 📋 Theo chính sách @break
                    @default ✏️ Nhập tay
                @endswitch
            </div>
            @if($warranty->finish_date)
                <div class="info-label">Ngày hoàn thành</div>
                <div class="info-value">{{ $warranty->finish_date->format('d/m/Y H:i') }}</div>
            @endif
        </div>

        {{-- Alert nếu gần hết hạn --}}
        @if($warranty->isWarrantyValid() && $warranty->daysRemaining() <= 30)
        <div style="padding: 1rem; border-radius: 10px; border: 1px solid #fbbf24; background: #fffbeb;">
            <p style="font-weight: 700; color: #92400e; margin-bottom: 4px;"><i class="fas fa-exclamation-triangle"></i> Sắp hết hạn bảo hành!</p>
            <p style="font-size: 0.85rem; color: #78350f;">Chỉ còn <strong>{{ $warranty->daysRemaining() }} ngày</strong> bảo hành.</p>
        </div>
        @endif
    </div>
</div>
@endsection
