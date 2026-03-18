@extends('layouts.admin')

@section('title', 'Danh sách phiếu sửa chữa')
@section('page_title', 'Quản lý sửa chữa')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h3 style="font-weight: 700; margin-bottom: 0.5rem;">Phiếu sửa chữa đang lưu hành</h3>
            <p style="color: var(--secondary); font-size: 0.9rem;">Tìm kiếm và quản lý tất cả các phiếu biên nhận và kỹ thuật.</p>
        </div>
        <a href="{{ route('tech.tickets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tiếp nhận máy mới
        </a>
    </div>

    <!-- Smart Filter & Search -->
    <div style="background: #f8fafc; padding: 1.25rem; border-radius: 12px; margin-bottom: 2rem; border: 1px solid #e2e8f0;">
        <form action="{{ route('tech.tickets.index') }}" method="GET" style="display: flex; gap: 1rem; flex-wrap: wrap; align-items: flex-end;">
            <div style="flex: 1; min-width: 250px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: var(--secondary); margin-bottom: 0.5rem;">Tìm kiếm (Mã, Tên, SĐT, Serial)</label>
                <div style="position: relative;">
                    <i class="fas fa-search" style="position: absolute; left: 12px; top: 12px; color: #94a3b8;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Nhập từ khóa tìm kiếm..." 
                        style="width: 100%; padding: 10px 12px 10px 36px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem;">
                </div>
            </div>
            
            <div style="width: 200px;">
                <label style="display: block; font-size: 0.8rem; font-weight: 600; color: var(--secondary); margin-bottom: 0.5rem;">Trạng thái</label>
                <select name="status" style="width: 100%; padding: 10px 12px; border: 1px solid #cbd5e1; border-radius: 8px;">
                    <option value="">Tất cả trạng thái</option>
                    @foreach(['Mới tiếp nhận', 'Đang kiểm tra', 'Đang sửa', 'Chờ linh kiện', 'Hoàn thành', 'Đã trả khách'] as $st)
                        <option value="{{ $st }}" {{ request('status') == $st ? 'selected' : '' }}>{{ $st }}</option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary" style="padding: 11px 24px;">
                Lọc kết quả
            </button>
            
            @if(request('search') || request('status'))
                <a href="{{ route('tech.tickets.index') }}" class="btn" style="padding: 11px 18px; background: #f1f5f9; color: var(--text-main);">
                    Xóa lọc
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Mã phiếu</th>
                    <th>Khách hàng</th>
                    <th>Thiết bị</th>
                    <th>Trạng thái</th>
                    <th>Tổng tiền</th>
                    <th>Ngày nhận</th>
                    <th style="text-align: right;">Hành động</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tickets as $ticket)
                <tr>
                    <td style="font-weight: 700; color: var(--primary);">{{ $ticket->ticket_code }}</td>
                    <td>
                        <div style="font-weight: 600;">{{ $ticket->customer->name }}</div>
                        <div style="font-size: 0.8rem; color: var(--secondary);">{{ $ticket->customer->phone }}</div>
                    </td>
                    <td>{{ $ticket->device->brand }} - {{ $ticket->device->model }}</td>
                    <td>
                        @php
                            $badgeClass = match($ticket->status) {
                                'Mới tiếp nhận' => 'badge-info',
                                'Đang sửa' => 'badge-warning',
                                'Hoàn thành' => 'badge-success',
                                'Chờ linh kiện' => 'badge-danger',
                                default => 'badge-secondary'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $ticket->status }}</span>
                    </td>
                    <td style="font-weight: 600;">{{ number_format($ticket->total_price) }}đ</td>
                    <td>{{ $ticket->received_date->format('d/m H:i') }}</td>
                    <td style="text-align: right;">
                        <a href="{{ route('tech.tickets.show', $ticket->id) }}" class="btn" style="padding: 6px 12px; background: #eff6ff; color: var(--primary);">
                            Chi tiết <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $tickets->links() }}
    </div>
</div>
@endsection
