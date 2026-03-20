<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\RepairTicket;
use App\Models\Customer;
use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\Part;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\NotificationService;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = RepairTicket::with(['customer', 'device']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('ticket_code', 'LIKE', "%$search%")
                  ->orWhereHas('customer', function($q2) use ($search) {
                      $q2->where('name', 'LIKE', "%$search%")->orWhere('phone', 'LIKE', "%$search%");
                  })
                  ->orWhereHas('device', function($q2) use ($search) {
                      $q2->where('serial_number', 'LIKE', "%$search%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        return view('tech.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $customers = Customer::all();
        $categories = DeviceCategory::all();
        return view('tech.tickets.create', compact('customers', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'brand' => 'required|string',
            'model' => 'required|string',
            'serial_number' => 'required|string|unique:devices,serial_number',
            'category_id' => 'required|exists:device_categories,id',
            'description' => 'required|string',
        ]);

        // 1. Tạo hoặc lấy thiết bị
        $device = Device::create([
            'serial_number' => $request->serial_number,
            'model' => $request->model,
            'brand' => $request->brand,
            'category_id' => $request->category_id,
            'customer_id' => $request->customer_id,
        ]);

        // 2. Tạo phiếu sửa chữa
        $ticketCode = 'ALMUS-' . strtoupper(Str::random(6));
        $ticket = RepairTicket::create([
            'ticket_code' => $ticketCode,
            'customer_id' => $request->customer_id,
            'device_id' => $device->id,
            'description' => $request->description,
            'status' => 'Mới tiếp nhận',
            'received_date' => now(),
        ]);

        return redirect()->route('tech.tickets.show', $ticket->id)->with('success', 'Tạo phiếu sửa chữa thành công!');
    }

    public function show($id)
    {
        $ticket = RepairTicket::with(['customer', 'device', 'details.part', 'technician'])->findOrFail($id);
        $parts = Part::where('stock', '>', 0)->get();
        $technicians = \App\Models\User::whereHas('role', function($q) {
            $q->where('role_name', 'Kỹ thuật viên');
        })->get();
        return view('tech.tickets.show', compact('ticket', 'parts', 'technicians'));
    }

    public function updateStatus(Request $request, $id)
    {
        $ticket = RepairTicket::findOrFail($id);
        $ticket->update(['status' => $request->status]);
        
        if ($request->status == 'Hoàn thành') {
            $ticket->update(['finish_date' => now()]);
        }

        // Thông báo khách hàng qua Email
        NotificationService::notifyCustomer($ticket, "Phiếu sửa chữa của bạn đã được cập nhật trạng thái mới: " . $request->status);

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
    }

    public function addPart(Request $request, $id)
    {
        $request->validate([
            'part_id' => 'required|exists:parts,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $ticket = RepairTicket::findOrFail($id);
        $part = Part::findOrFail($request->part_id);

        if ($part->stock < $request->quantity) {
            return redirect()->back()->with('error', 'Linh kiện trong kho không đủ!');
        }

        // Tạo chi tiết sửa chữa (chưa duyệt)
        $isManager = auth()->user()->isManager() || auth()->user()->isAdmin();
        
        $ticket->details()->create([
            'part_id' => $part->id,
            'quantity' => $request->quantity,
            'price_at_time' => $part->price,
            'is_approved' => $isManager, // Tự động duyệt nếu là Manager
            'approved_by' => $isManager ? auth()->id() : null,
        ]);

        if ($isManager) {
            $oldStock = $part->stock;
            $part->decrement('stock', $request->quantity);
            
            \App\Models\InventoryLog::create([
                'part_id' => $part->id,
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'old_stock' => $oldStock,
                'new_stock' => $part->stock,
                'change_amount' => -$request->quantity,
                'type' => 'export',
                'reason' => 'Xuất cho phiếu ' . $ticket->ticket_code,
                'ticket_id' => $ticket->id
            ]);

            $this->updateTicketTotal($ticket);
            return redirect()->back()->with('success', 'Đã thêm linh kiện và cập nhật chi phí!');
        }

        // Nếu là KTV thêm, bắn thông báo cho Quản lý duyệt
        $managers = \App\Models\User::whereHas('role', fn($q) => $q->where('role_name', 'Quản lý'))->get();
        foreach ($managers as $manager) {
            NotificationService::send($manager->id, 'info', 'Yêu cầu linh kiện mới', "KTV " . \Illuminate\Support\Facades\Auth::user()->name . " yêu cầu linh kiện {$part->part_name} cho phiếu {$ticket->ticket_code}", route('tech.tickets.show', $ticket->id));
        }

        return redirect()->back()->with('success', 'Đã gửi yêu cầu sử dụng linh kiện, vui lòng chờ Quản lý duyệt!');
    }

    private function updateTicketTotal($ticket)
    {
        $total = $ticket->details()->where('is_approved', true)->sum(DB::raw('quantity * price_at_time'));
        $ticket->update(['total_price' => $total]);
    }

    // Manager Actions
    public function assignTechnician(Request $request, $id)
    {
        $request->validate(['technician_id' => 'required|exists:users,id']);
        $ticket = RepairTicket::findOrFail($id);
        $ticket->update(['technician_id' => $request->technician_id]);
        
        // Thông báo cho KTV
        NotificationService::send($request->technician_id, 'info', 'Phiếu sửa chữa mới', "Bạn đã được phân công xử lý phiếu {$ticket->ticket_code}", route('tech.tickets.show', $ticket->id));

        return redirect()->back()->with('success', 'Đã phân công kỹ thuật viên!');
    }

    public function approveQuote(Request $request, $id)
    {
        $ticket = RepairTicket::findOrFail($id);
        $ticket->update([
            'is_manager_approved' => true,
            'manager_id' => \Illuminate\Support\Facades\Auth::id()
        ]);
        
        // Thông báo khách hàng duyệt báo giá
        NotificationService::notifyCustomer($ticket, "Báo giá cho thiết bị {$ticket->device->model} của bạn đã được duyệt. Vui lòng xác nhận để chúng tôi bắt đầu sửa chữa.");

        return redirect()->back()->with('success', 'Đã duyệt báo giá, hệ thống sẽ thông báo cho khách hàng!');
    }

    public function approvePart(Request $request, $detailId)
    {
        $detail = \App\Models\RepairDetail::findOrFail($detailId);
        if ($detail->is_approved) {
            return redirect()->back()->with('info', 'Linh kiện này đã được duyệt trước đó.');
        }

        $part = $detail->part;
        if ($part->stock < $detail->quantity) {
            return redirect()->back()->with('error', 'Kho không đủ linh kiện để duyệt!');
        }

        $detail->update([
            'is_approved' => true,
            'approved_by' => \Illuminate\Support\Facades\Auth::id()
        ]);

        $oldStock = $part->stock;
        $part->decrement('stock', $detail->quantity);

        \App\Models\InventoryLog::create([
            'part_id' => $part->id,
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'old_stock' => $oldStock,
            'new_stock' => $part->stock,
            'change_amount' => -$detail->quantity,
            'type' => 'export',
            'reason' => 'Xuất cho phiếu ' . $detail->ticket->ticket_code,
            'ticket_id' => $detail->ticket->id
        ]);

        $this->updateTicketTotal($detail->ticket);

        // Thông báo cho KTV là linh kiện đã được duyệt
        if ($detail->ticket->technician_id) {
            NotificationService::send($detail->ticket->technician_id, 'success', 'Linh kiện được duyệt', "Yêu cầu linh kiện {$part->part_name} cho phiếu {$detail->ticket->ticket_code} đã được Quản lý duyệt.", route('tech.tickets.show', $detail->ticket->id));
        }

        return redirect()->back()->with('success', 'Đã duyệt xuất linh kiện!');
    }
    public function updateQuote(Request $request, $id)
    {
        $request->validate(['quote_price' => 'required|numeric|min:0']);
        $ticket = RepairTicket::findOrFail($id);
        $ticket->update(['quote_price' => $request->quote_price]);

        return redirect()->back()->with('success', 'Đã cập nhật báo giá cho phiếu!');
    }

    public function confirmTicket(Request $request, $id)
    {
        $ticket = RepairTicket::findOrFail($id);
        $ticket->update([
            'is_confirmed' => true,
            'confirmation_note' => $request->note ?? 'Khách đã xác nhận qua điện thoại'
        ]);

        return redirect()->back()->with('success', 'Xác nhận sửa chữa thành công!');
    }

    public function uploadImage(Request $request, $id)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $ticket = RepairTicket::findOrFail($id);
        
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('repairs', 'public');
            $ticket->images()->create([
                'image_path' => $path,
                'type' => $ticket->status == 'Mới tiếp nhận' ? 'before' : 'after',
            ]);
        }

        return redirect()->back()->with('success', 'Tải ảnh lên thành công!');
    }

    public function deleteImage($id)
    {
        $image = \App\Models\RepairImage::findOrFail($id);
        
        // Delete from storage
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($image->image_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
        }
        
        $image->delete();
        return redirect()->back()->with('success', 'Đã xóa ảnh thành công!');
    }

    public function print($id)
    {
        $ticket = RepairTicket::with(['customer', 'device', 'details.part'])->findOrFail($id);
        return view('tech.tickets.print', compact('ticket'));
    }
}
