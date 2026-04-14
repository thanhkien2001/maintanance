@extends('layouts.admin')

@section('title', 'Chi tiết phiếu ' . $ticket->ticket_code)
@section('page_title', 'Chi tiết sửa chữa')

@section('styles')
<style>
    .ticket-header {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    .info-label { font-size: 0.8rem; color: var(--secondary); margin-bottom: 2px; }
    .info-value { font-weight: 600; margin-bottom: 12px; }
    .status-form {
        display: flex;
        gap: 10px;
        align-items: center;
    }
</style>
@endsection

@section('content')
<div class="ticket-header">
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1.5rem; border-bottom: 1px solid #f1f5f9; padding-bottom: 1rem;">
            <div>
                <h2 style="font-weight: 800; color: var(--primary);">{{ $ticket->ticket_code }}</h2>
                <p style="color: var(--secondary);">Ngày tiếp nhận: {{ $ticket->received_date->format('d/m/Y H:i') }}</p>
            </div>
            <div style="text-align: right;">
                <a href="{{ route('tech.tickets.print', $ticket->id) }}" target="_blank" class="btn" style="background: #f1f5f9; color: var(--secondary); margin-bottom: 10px;">
                    <i class="fas fa-print"></i> In biên nhận
                </a><br>
                <span class="badge" style="font-size: 1rem; padding: 6px 16px;">{{ $ticket->status }}</span>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <h4 style="margin-bottom: 15px; border-left: 4px solid var(--primary); padding-left: 10px;">Khách hàng</h4>
                <div class="info-label">Tên khách hàng</div>
                <div class="info-value">{{ $ticket->customer->name }}</div>
                <div class="info-label">Số điện thoại</div>
                <div class="info-value">{{ $ticket->customer->phone }}</div>
            </div>
            <div>
                <h4 style="margin-bottom: 15px; border-left: 4px solid var(--primary); padding-left: 10px;">Thiết bị</h4>
                <div class="info-label">Model / Hãng</div>
                <div class="info-value">{{ $ticket->device->brand }} {{ $ticket->device->model }}</div>
                <div class="info-label">Số Serial</div>
                <div class="info-value">{{ $ticket->device->serial_number }}</div>
            </div>
        </div>

        <div style="margin-top: 20px; padding: 15px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0; display: flex; align-items: center; gap: 20px;">
            <div>
                @php
                    $trackingUrl = request()->getSchemeAndHttpHost() . route('track.search', ['ticket_code' => $ticket->ticket_code, 'phone' => $ticket->customer->phone], false);
                @endphp
                {!! QrCode::size(100)->generate($trackingUrl) !!}
            </div>
            <div>
                <div style="font-weight: 700; color: var(--primary); margin-bottom: 5px;">Mã QR Tra cứu</div>
                <p style="font-size: 0.85rem; color: var(--secondary);">Quét mã này để tra cứu tiến độ nhanh chóng.</p>
                <a href="{{ route('track.search', ['ticket_code' => $ticket->ticket_code, 'phone' => $ticket->customer->phone]) }}" target="_blank" style="font-size: 0.8rem; color: var(--primary); font-weight: 600;">Xem link tra cứu</a>
            </div>
        </div>

        <div style="margin-top: 20px; padding: 15px; background: #fffbeb; border-radius: 8px; border-left: 4px solid #f59e0b;">
            <div class="info-label" style="color: #92400e;">Mô tả lỗi từ khách hàng</div>
            <div style="font-weight: 500;">{{ $ticket->description }}</div>
        </div>

        @if($ticket->customer_note)
        <div style="margin-top: 15px; padding: 15px; background: #f0f9ff; border-radius: 8px; border-left: 4px solid var(--primary);">
            <div class="info-label" style="color: var(--primary);">Lời nhắn từ khách hàng (Trực tuyến)</div>
            <div style="font-weight: 600; color: #1e293b;">"{{ $ticket->customer_note }}"</div>
        </div>
        @endif
    </div>

    <div class="card" style="display: flex; flex-direction: column; gap: 20px;">
        <h4 style="font-weight: 700;">Hình ảnh thiết bị</h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 10px;">
            @foreach($ticket->images as $image)
                <div style="position: relative; group;">
                    <a href="{{ asset('storage/' . $image->image_path) }}" target="_blank">
                        <img src="{{ asset('storage/' . $image->image_path) }}" style="width: 100%; aspect-ratio: 1/1; object-fit: cover; border-radius: 8px; border: 1px solid #e2e8f0;">
                    </a>
                    <form action="{{ route('tech.tickets.delete-image', $image->id) }}" method="POST" 
                          onsubmit="return confirm('Bạn có chắc chắn muốn xóa ảnh này?')"
                          style="position: absolute; top: -5px; right: -5px;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background: #ef4444; color: white; border: none; border-radius: 50%; width: 22px; height: 22px; cursor: pointer; display: flex; align-items: center; justify-content: center; font-size: 10px; box-shadow: 0 2px 4px rgba(0,0,0,0.2);">
                            <i class="fas fa-times"></i>
                        </button>
                    </form>
                </div>
            @endforeach
            @if($ticket->images->isEmpty())
                <p style="font-size: 0.8rem; color: var(--secondary); grid-column: 1/-1;">Chưa có hình ảnh hiện trạng.</p>
            @endif
        </div>
        
        <form action="{{ route('tech.tickets.upload-image', $ticket->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div style="display: flex; gap: 8px;">
                <input type="file" name="image" required style="flex: 1; font-size: 0.8rem;">
                <button type="submit" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.8rem;">
                    <i class="fas fa-upload"></i>
                </button>
            </div>
        </form>

        <hr style="border: 0; border-top: 1px solid #f1f5f9;">

        <!-- Quoting & Confirmation -->
        <div style="background: {{ $ticket->is_confirmed ? '#ecfdf5' : ($ticket->is_manager_approved ? '#eff6ff' : '#fff7ed') }}; padding: 15px; border-radius: 10px; border: 1px dashed {{ $ticket->is_confirmed ? '#10b981' : ($ticket->is_manager_approved ? '#3b82f6' : '#f97316') }};">
            <h4 style="font-weight: 700; color: {{ $ticket->is_confirmed ? '#065f46' : ($ticket->is_manager_approved ? '#1e40af' : '#9a3412') }}; margin-bottom: 10px;">
                <i class="fas {{ $ticket->is_confirmed ? 'fa-check-circle' : ($ticket->is_manager_approved ? 'fa-clipboard-check' : 'fa-exclamation-circle') }}"></i> Báo giá & Xác nhận
            </h4>
            
            <form action="{{ route('tech.tickets.update-quote', $ticket->id) }}" method="POST" style="margin-bottom: 10px;">
                @csrf
                <div class="info-label">Giá báo khách (VNĐ)</div>
                <div style="display: flex; gap: 8px;">
                    <input type="text" name="quote_price" value="{{ number_format($ticket->quote_price, 0, '.', ',') }}" class="form-control mask-money" style="flex: 1; padding: 6px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <button type="submit" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.8rem;">Lưu</button>
                </div>
            </form>

            @if($ticket->quote_price > 0 && !$ticket->is_manager_approved && (Auth::user()->isManager() || Auth::user()->isAdmin()))
                <form action="{{ route('tech.tickets.approve-quote', $ticket->id) }}" method="POST" style="margin-bottom: 10px;">
                    @csrf
                    <button type="submit" class="btn" style="width: 100%; background: #3b82f6; color: white;">
                        <i class="fas fa-check"></i> Duyệt báo giá ngay
                    </button>
                </form>
            @elseif($ticket->is_manager_approved && !$ticket->is_confirmed)
                <div style="font-size: 0.85rem; color: #1e40af; font-weight: 600; margin-bottom: 10px;">
                    <i class="fas fa-info-circle"></i> Đã được Quản lý duyệt báo giá. Đang chờ khách phản hồi.
                </div>
                <form action="{{ route('tech.tickets.confirm', $ticket->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn" style="width: 100%; background: #f97316; color: white;">
                        Khách xác nhận sửa
                    </button>
                </form>
            @elseif($ticket->is_confirmed)
                <div style="font-size: 0.85rem; color: #065f46; font-weight: 600;">
                    <i class="fas fa-check-double"></i> Đã xác nhận: {{ $ticket->confirmation_note }}
                </div>
            @endif
        </div>

        <h4 style="font-weight: 700;">Hành động</h4>

        @if(Auth::user()->isManager() || Auth::user()->isAdmin())
        <form action="{{ route('tech.tickets.assign', $ticket->id) }}" method="POST" style="margin-bottom: 15px;">
            @csrf
            <div class="info-label">Phân công kỹ thuật viên</div>
            <div style="display: flex; gap: 8px;">
                <select name="technician_id" class="form-control" style="flex: 1; padding: 8px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <option value="">-- Chọn KTV --</option>
                    @foreach($technicians as $tech)
                        <option value="{{ $tech->id }}" @selected($ticket->technician_id == $tech->id)>{{ $tech->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary" style="padding: 8px 12px;">Gán</button>
            </div>
        </form>
        @endif
        
        <form action="{{ route('tech.tickets.update-status', $ticket->id) }}" method="POST">
            @csrf
            <div class="info-label">Cập nhật trạng thái</div>
            <div style="display: flex; gap: 8px;">
                <select name="status" class="form-control" style="flex: 1; padding: 8px; border-radius: 6px; border: 1px solid #e2e8f0;">
                    <option value="Mới tiếp nhận" @selected($ticket->status == 'Mới tiếp nhận')>Mới tiếp nhận</option>
                    <option value="Đang kiểm tra" @selected($ticket->status == 'Đang kiểm tra')>Đang kiểm tra</option>
                    <option value="Đang sửa" @selected($ticket->status == 'Đang sửa')>Đang sửa</option>
                    <option value="Chờ linh kiện" @selected($ticket->status == 'Chờ linh kiện')>Chờ linh kiện</option>
                    <option value="Hoàn thành" @selected($ticket->status == 'Hoàn thành')>Hoàn thành</option>
                    <option value="Đã trả khách" @selected($ticket->status == 'Đã trả khách')>Đã trả khách</option>
                </select>
                <button type="submit" class="btn btn-primary" style="padding: 8px 12px;"><i class="fas fa-sync"></i></button>
            </div>
        </form>

        <div style="margin-top: auto; padding-top: 20px; border-top: 1px solid #f1f5f9;">
            <div class="info-label">Tổng chi phí dự kiến</div>
            <div style="font-size: 2rem; font-weight: 800; color: #16a34a;">{{ number_format($ticket->total_price, 0, ',', '.') }}đ</div>
        </div>
    </div>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-weight: 700;">Linh kiện thay thế</h3>
        @if($ticket->status != 'Hoàn thành')
        <button onclick="document.getElementById('add-part-modal').style.display = 'block'" class="btn btn-primary" style="padding: 6px 16px; font-size: 0.9rem;">
            <i class="fas fa-plus"></i> Thêm linh kiện
        </button>
        @endif
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Linh kiện</th>
                    <th>Số lượng</th>
                    <th>Đơn giá</th>
                    <th>Thành tiền</th>
                    <th style="text-align: right;">Ghi chú</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ticket->details as $detail)
                <tr>
                    <td style="font-weight: 600;">{{ $detail->part->part_name }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>{{ number_format($detail->price_at_time, 0, ',', '.') }}đ</td>
                    <td style="font-weight: 700;">{{ number_format($detail->quantity * $detail->price_at_time, 0, ',', '.') }}đ</td>
                    <td style="text-align: right;">
                        @if(!$detail->is_approved)
                            <span class="badge badge-warning" style="font-size: 0.75rem;">Đang chờ duyệt</span>
                            @if(Auth::user()->isManager() || Auth::user()->isAdmin())
                                <form action="{{ route('tech.tickets.approve-part', $detail->id) }}" method="POST" style="display: inline-block; margin-left: 5px;">
                                    @csrf
                                    <button type="submit" title="Duyệt ngay" style="border:none; background:none; color:#10b981; cursor:pointer;"><i class="fas fa-check-circle"></i></button>
                                </form>
                            @endif
                        @else
                            <span class="badge badge-success" style="font-size: 0.75rem;"><i class="fas fa-check"></i> Đã duyệt</span>
                        @endif
                        <div style="font-size: 0.75rem; color: var(--secondary);">{{ $detail->note ?? '---' }}</div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--secondary); padding: 30px;">Chưa sử dụng linh kiện</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Thêm linh kiện (Simplified) -->
<div id="add-part-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
    <div class="card" style="max-width: 500px; margin: 100px auto;">
        <h3 style="margin-bottom: 20px;">Thêm linh kiện vào phiếu</h3>
        <form action="{{ route('tech.tickets.add-part', $ticket->id) }}" method="POST">
            @csrf
            <div style="margin-bottom: 15px;">
                <label class="info-label">Chọn linh kiện</label>
                <select name="part_id" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2e8f0;">
                    @foreach($parts as $part)
                        <option value="{{ $part->id }}">{{ $part->part_name }} (Kho: {{ $part->stock }}) - {{ number_format($part->price, 0, ',', '.') }}đ</option>
                    @endforeach
                </select>
            </div>
            <div style="margin-bottom: 20px;">
                <label class="info-label">Số lượng</label>
                <input type="number" name="quantity" value="1" min="1" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2e8f0;">
            </div>
            <div style="display: flex; gap: 10px; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('add-part-modal').style.display = 'none'" class="btn" style="background: #f1f5f9;">Đóng</button>
                <button type="submit" class="btn btn-primary">Xác nhận thêm</button>
            </div>
        </form>
    </div>
</div>
@endsection
