@extends('layouts.admin')

@section('title', 'Danh sách phiếu sửa chữa')
@section('page_title', 'Quản lý sửa chữa')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Phiếu sửa chữa đang lưu hành</h3>
        <a href="{{ route('tech.tickets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tiếp nhận máy mới
        </a>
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
