@extends('layouts.admin')

@section('title', 'Danh sách phiếu bảo hành')
@section('page_title', 'Quản lý bảo hành')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-weight: 700; margin-bottom: 0.5rem;">📋 Phiếu bảo hành đang lưu hành</h3>
            <p style="color: var(--secondary); font-size: 0.9rem;">Quản lý tất cả phiếu bảo hành thiết bị của khách hàng.</p>
        </div>
        <div style="display: flex; gap: 0.5rem;">
            <a href="{{ route('tech.warranties.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tạo phiếu bảo hành
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <div style="background: #f8fafc; padding: 1.25rem; border-radius: 12px; margin-bottom: 2rem; border: 1px solid #e2e8f0;">
        <form action="{{ route('tech.warranties.index') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 250px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: var(--secondary); margin-bottom: 0.5rem;">Tìm kiếm (Mã phiếu, Tên KH, SĐT, Serial)</label>
                <div style="position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 12px; top: 12px; color: #94a3b8;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nhập từ khóa..."
                        style="width: 100%; padding: 10px 12px 10px 36px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem;">
                </div>
            </div>
            <div style="width: 200px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: var(--secondary); margin-bottom: 0.5rem;">Trạng thái</label>
                <select name="status" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                    <option value="">Tất cả trạng thái</option>
                    @foreach($statuses as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary" style="padding: 11px 24px;">Lọc kết quả</button>
            @if(request('search') || request('status'))
                <a href="{{ route('tech.warranties.index') }}" class="btn" style="padding: 11px 18px; background: #f1f5f9; color: var(--text-main);">Xóa lọc</a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Mã BH</th>
                    <th>Khách hàng</th>
                    <th>Thiết bị / Serial</th>
                    <th>Trạng thái</th>
                    <th>Hạn BH</th>
                    <th>Ngày tiếp nhận</th>
                    <th style="text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @forelse($warranties as $w)
                <tr>
                    <td style="font-weight: 700; color: #7c3aed;">{{ $w->card_code }}</td>
                    <td>
                        <div style="font-weight: 600;">{{ $w->customer->name }}</div>
                        <div style="font-size: 0.8rem; color: var(--secondary);">{{ $w->customer->phone }}</div>
                    </td>
                    <td>
                        <div>{{ $w->device->brand }} - {{ $w->device->model }}</div>
                        <div style="font-size: 0.8rem; color: var(--secondary); font-family: monospace;">{{ $w->device->serial_number }}</div>
                    </td>
                    <td>
                        @php
                            $badgeClass = match($w->status) {
                                'Mới tiếp nhận' => 'badge-info',
                                'Đang kiểm tra' => 'badge-warning',
                                'Đang sửa BH'   => 'badge-warning',
                                'Chờ linh kiện' => 'badge-danger',
                                'Hoàn thành'    => 'badge-success',
                                'Đã trả khách'  => 'badge-success',
                                default         => 'badge-info',
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $w->status }}</span>
                    </td>
                    <td>
                        @if($w->isWarrantyValid())
                            <span style="color: #166534; font-weight: 600; font-size: 0.85rem;">
                                <i class="fas fa-check-circle"></i> {{ $w->warranty_end->format('d/m/Y') }}
                                <br><small style="color: #64748b;">còn {{ $w->daysRemaining() }} ngày</small>
                            </span>
                        @else
                            <span style="color: #991b1b; font-weight: 600; font-size: 0.85rem;">
                                <i class="fas fa-times-circle"></i> {{ $w->warranty_end->format('d/m/Y') }}
                                <br><small>Đã hết hạn</small>
                            </span>
                        @endif
                    </td>
                    <td>{{ $w->received_date->format('d/m H:i') }}</td>
                    <td style="text-align: right;">
                        <a href="{{ route('tech.warranties.show', $w->id) }}" class="btn" style="padding: 6px 12px; background: #f5f3ff; color: #7c3aed;">
                            Chi tiết <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: var(--secondary);">
                        <i class="fas fa-shield-alt" style="font-size: 2rem; margin-bottom: 0.5rem; display: block; color: #cbd5e1;"></i>
                        Chưa có phiếu bảo hành nào.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $warranties->links() }}
    </div>
</div>
@endsection
