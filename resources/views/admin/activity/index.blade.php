@extends('layouts.admin')

@section('title', 'Nhật ký hoạt động')
@section('page_title', 'Lịch sử thao tác hệ thống')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Danh sách hoạt động gần đây</h3>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Người thực hiện</th>
                    <th>Hành động</th>
                    <th>Đối tượng</th>
                    <th>ID</th>
                    <th>Thời gian</th>
                    <th style="text-align: right;">IP</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td>
                        <div style="font-weight: 600;">{{ $log->user->name }}</div>
                        <div style="font-size: 0.75rem; color: var(--secondary);">{{ $log->user->email }}</div>
                    </td>
                    <td>
                        <span class="badge" style="background: #e0f2fe; color: #0369a1;">{{ $log->action }}</span>
                    </td>
                    <td>{{ class_basename($log->model_type) }}</td>
                    <td style="font-family: monospace;">#{{ $log->model_id }}</td>
                    <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                    <td style="text-align: right; color: var(--secondary); font-size: 0.8rem;">{{ $log->ip_address }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div style="margin-top: 1.5rem;">
        {{ $logs->links() }}
    </div>
</div>
@endsection
