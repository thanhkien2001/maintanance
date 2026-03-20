@extends('layouts.admin')

@section('title', 'ALMUS Tech - Tổng quan')
@section('page_title', 'Tổng quan hệ thống')

@section('styles')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--white);
        padding: 1.5rem;
        border-radius: 12px;
        box-shadow: var(--card-shadow);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .stat-info .value {
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .stat-info .label {
        color: var(--secondary);
        font-size: 0.9rem;
        font-weight: 600;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .icon-blue { background: #eff6ff; color: #2563eb; }
    .icon-green { background: #f0fdf4; color: #16a34a; }
    .icon-orange { background: #fff7ed; color: #ea580c; }
    .icon-purple { background: #faf5ff; color: #9333ea; }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
    }

    .recent-list {
        list-style: none;
    }

    .recent-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .recent-item:last-child {
        border-bottom: none;
    }

    .recent-item .avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }
</style>
@endsection

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-info">
            <div class="value">{{ $totalTickets }}</div>
            <div class="label">Phiếu sửa chữa</div>
        </div>
        <div class="stat-icon icon-blue">
            <i class="fas fa-file-invoice"></i>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <div class="value">{{ $pendingTickets }}</div>
            <div class="label">Đang xử lý</div>
        </div>
        <div class="stat-icon icon-orange">
            <i class="fas fa-tools"></i>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <div class="value">{{ $totalUsers }}</div>
            <div class="label">Nhân viên</div>
        </div>
        <div class="stat-icon icon-purple">
            <i class="fas fa-user-tie"></i>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-info">
            <div class="value">{{ number_format($totalRevenue, 0, ',', '.') }}đ</div>
            <div class="label">Doanh thu</div>
        </div>
        <div class="stat-icon icon-green">
            <i class="fas fa-hand-holding-usd"></i>
        </div>
    </div>
</div>

@if(Auth::user()->isManager() || Auth::user()->isAdmin())
<div style="margin-bottom: 2rem;">
    <h3 style="font-weight: 700; margin-bottom: 1rem; color: var(--primary);"><i class="fas fa-tasks"></i> Công việc cần duyệt</h3>
    <div class="stats-grid">
        <div class="stat-card" style="border-bottom: 3px solid #ef4444;">
            <div class="stat-info">
                <div class="value" style="color: #ef4444;">{{ $unassignedTickets }}</div>
                <div class="label">Chưa gán kỹ thuật viên</div>
            </div>
            <div class="stat-icon" style="background: #fef2f2; color: #ef4444;">
                <i class="fas fa-user-plus"></i>
            </div>
        </div>
        <div class="stat-card" style="border-bottom: 3px solid #f59e0b;">
            <div class="stat-info">
                <div class="value" style="color: #f59e0b;">{{ $pendingManagerApproval }}</div>
                <div class="label">Chờ duyệt báo giá</div>
            </div>
            <div class="stat-icon" style="background: #fffbeb; color: #f59e0b;">
                <i class="fas fa-file-signature"></i>
            </div>
        </div>
        <div class="stat-card" style="border-bottom: 3px solid #3b82f6;">
            <div class="stat-info">
                <div class="value" style="color: #3b82f6;">{{ $pendingPartApproval }}</div>
                <div class="label">Yêu cầu linh kiện</div>
            </div>
            <div class="stat-icon" style="background: #eff6ff; color: #3b82f6;">
                <i class="fas fa-cubes"></i>
            </div>
        </div>
    </div>
</div>
@endif

<div class="stats-grid" style="grid-template-columns: 1fr 1fr; margin-bottom: 2rem;">
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 1.5rem;">Doanh thu năm {{ date('Y') }}</h3>
        <canvas id="revenueChart" height="100"></canvas>
    </div>
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 1.5rem;">Phân bổ trạng thái</h3>
        <canvas id="statusChart" height="100"></canvas>
    </div>
</div>

<div class="dashboard-grid">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h3 style="font-weight: 700;">Phiếu sửa chữa gần đây</h3>
            <a href="{{ route('tech.tickets.index') }}" style="color: var(--primary); font-size: 0.9rem; font-weight: 600; text-decoration: none;">Xem tất cả</a>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Mã phiếu</th>
                        <th>Khách hàng</th>
                        <th>Thiết bị</th>
                        <th>Trạng thái</th>
                        <th>Ngày nhận</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentTickets as $ticket)
                    <tr>
                        <td style="font-weight: 600;">{{ $ticket->ticket_code }}</td>
                        <td>{{ $ticket->customer->name }}</td>
                        <td>{{ $ticket->device->brand }} {{ $ticket->device->model }}</td>
                        <td>
                            <span class="badge {{ $ticket->status == 'Hoàn thành' ? 'badge-success' : 'badge-info' }}">
                                {{ $ticket->status }}
                            </span>
                        </td>
                        <td>{{ $ticket->received_date->format('d/m/Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 1.5rem;">Cảnh báo linh kiện</h3>
        <ul class="recent-list">
            @foreach($lowStockParts as $part)
            <li class="recent-item">
                <div class="avatar" style="background: #fee2e2; color: #991b1b;">{{ substr($part->part_name, 0, 1) }}</div>
                <div style="flex: 1;">
                    <div style="font-weight: 600; font-size: 0.9rem;">{{ $part->part_name }}</div>
                    <div style="font-size: 0.8rem; color: var(--secondary);">Mã: {{ $part->part_code }}</div>
                </div>
                <div style="text-align: right;">
                    <div style="font-weight: 700; color: #991b1b;">{{ $part->stock }}</div>
                    <div style="font-size: 0.7rem; color: var(--secondary);">Còn lại</div>
                </div>
            </li>
            @endforeach
        </ul>
        @if($lowStockParts->isEmpty())
            <p style="text-align: center; color: var(--secondary); padding: 20px;">Kho ổn định, không có cảnh báo.</p>
        @endif
    </div>
</div>

<div class="dashboard-grid" style="margin-top: 1.5rem;">
    <!-- Top Linh kiện -->
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 1.5rem;">Linh kiện sử dụng nhiều</h3>
        <table style="font-size: 0.9rem;">
            <thead>
                <tr>
                    <th>Linh kiện</th>
                    <th style="text-align: right;">Số lượng</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topParts as $tp)
                <tr>
                    <td>{{ $tp->part->part_name }}</td>
                    <td style="text-align: right; font-weight: 700; color: var(--primary);">{{ $tp->total_used }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Hiệu suất KTV -->
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 1.5rem;">Top Kỹ thuật viên</h3>
        <ul class="recent-list">
            @foreach($techPerformance as $tp)
            <li class="recent-item">
                <div class="avatar icon-purple">{{ substr($tp->technician->name ?? '?', 0, 1) }}</div>
                <div style="flex: 1;">
                    <div style="font-weight: 600; font-size: 0.9rem;">{{ $tp->technician->name ?? 'N/A' }}</div>
                    <div style="font-size: 0.8rem; color: var(--secondary);">Hoàn thành: <strong>{{ $tp->total_completed }}</strong> phiếu</div>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Revenue Chart
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revCtx, {
        type: 'line',
        data: {
            labels: ['Tháng 1', 'Tháng 2', 'Tháng 3', 'Tháng 4', 'Tháng 5', 'Tháng 6', 'Tháng 7', 'Tháng 8', 'Tháng 9', 'Tháng 10', 'Tháng 11', 'Tháng 12'],
            datasets: [{
                label: 'Doanh thu (VNĐ)',
                data: {!! json_encode(collect(range(1, 12))->map(fn($m) => $revenueData[$m] ?? 0)->values()) !!},
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                fill: true,
                tension: 0.4
            }]
        }
    });

    // Status Chart
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode(array_keys($statusData)) !!},
            datasets: [{
                data: {!! json_encode(array_values($statusData)) !!},
                backgroundColor: ['#3b82f6', '#f59e0b', '#10b981', '#ef4444', '#6366f1', '#8b5cf6']
            }]
        },
        options: {
            plugins: {
                legend: { position: 'bottom' }
            }
        }
    });
</script>
@endsection
