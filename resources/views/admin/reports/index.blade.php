@extends('layouts.admin')

@section('title', 'Báo cáo & Thống kê')
@section('page_title', 'Hệ thống báo cáo chi tiết')

@section('content')
<div style="display: flex; justify-content: flex-end; margin-bottom: 2rem;">
    <a href="{{ route('admin.reports.export') }}" class="btn btn-primary" style="background: #16a34a;">
        <i class="fas fa-file-excel"></i> Xuất Excel (CSV)
    </a>
</div>

<div class="stats-grid">
    <div class="card" style="background: linear-gradient(135deg, #2563eb, #1e40af); color: white;">
        <h3 style="font-size: 0.9rem; opacity: 0.8; margin-bottom: 10px;">Doanh thu tháng {{ date('m/Y') }}</h3>
        <div style="font-size: 2rem; font-weight: 800;">{{ number_format($monthlyRevenue) }}đ</div>
        <p style="font-size: 0.8rem; margin-top: 10px;"><i class="fas fa-chart-line"></i> Dựa trên các phiếu đã tiếp nhận.</p>
    </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 20px;">
    <!-- Top Linh kiện -->
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-box" style="color: #f59e0b;"></i> Linh kiện sử dụng nhiều
        </h3>
        <table>
            <thead>
                <tr>
                    <th>Linh kiện</th>
                    <th style="text-align: right;">Số lượng đã dùng</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topParts as $item)
                <tr>
                    <td style="font-weight: 600;">{{ $item->part->part_name }}</td>
                    <td style="text-align: right; font-weight: 700; color: var(--primary);">{{ $item->total_used }} {{ $item->part->unit }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Hiệu suất KTV -->
    <div class="card">
        <h3 style="font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-user-check" style="color: #10b981;"></i> Hiệu suất Kỹ thuật viên
        </h3>
        <table>
            <thead>
                <tr>
                    <th>Kỹ thuật viên</th>
                    <th style="text-align: right;">Phiếu đã hoàn thành</th>
                </tr>
            </thead>
            <tbody>
                @foreach($techPerformance as $item)
                <tr>
                    <td style="font-weight: 600;">{{ $item->technician->name ?? 'N/A' }}</td>
                    <td style="text-align: right;">
                        <span class="badge badge-success" style="font-size: 0.9rem;">{{ $item->total_completed }} phiếu</span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
