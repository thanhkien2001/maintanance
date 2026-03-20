<?php

namespace App\Http\Controllers\Warranty;

use App\Http\Controllers\Controller;
use App\Models\WarrantyCard;
use App\Models\Customer;
use App\Models\Device;
use App\Models\DeviceCategory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class WarrantyController extends Controller
{
    public function index(Request $request)
    {
        $query = WarrantyCard::with(['customer', 'device', 'technician']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('card_code', 'LIKE', "%$search%")
                  ->orWhereHas('customer', function ($q2) use ($search) {
                      $q2->where('name', 'LIKE', "%$search%")->orWhere('phone', 'LIKE', "%$search%");
                  })
                  ->orWhereHas('device', function ($q2) use ($search) {
                      $q2->where('serial_number', 'LIKE', "%$search%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $warranties = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();
        $statuses = WarrantyCard::STATUSES;

        return view('tech.warranties.index', compact('warranties', 'statuses'));
    }

    public function create()
    {
        $customers   = Customer::orderBy('name')->get();
        $categories  = DeviceCategory::all();
        $technicians = User::whereHas('role', fn($q) => $q->whereIn('role_name', ['Kỹ thuật viên', 'Quản lý', 'Admin']))->get();

        return view('tech.warranties.create', compact('customers', 'categories', 'technicians'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'        => 'required|exists:customers,id',
            'serial_number'      => 'required|string',
            'brand'              => 'required|string|max:100',
            'model'              => 'required|string|max:100',
            'category_id'        => 'required|exists:device_categories,id',
            'purchase_date'      => 'nullable|date',
            'warranty_months'    => 'required|integer|min:1|max:120',
            'customer_complaint' => 'required|string',
        ]);

        // Tìm hoặc tạo thiết bị
        $device = Device::firstOrCreate(
            ['serial_number' => $request->serial_number],
            [
                'model'       => $request->model,
                'brand'       => $request->brand,
                'category_id' => $request->category_id,
                'customer_id' => $request->customer_id,
                'buy_date'    => $request->purchase_date,
            ]
        );

        // Tính ngày bảo hành
        $warrantyStart = $request->purchase_date ? now() : now();
        $warrantyEnd   = $request->purchase_date
            ? \Carbon\Carbon::parse($request->purchase_date)->addMonths($request->warranty_months)
            : now()->addMonths($request->warranty_months);

        $cardCode = 'WC-' . strtoupper(Str::random(6));

        $warranty = WarrantyCard::create([
            'card_code'          => $cardCode,
            'customer_id'        => $request->customer_id,
            'device_id'          => $device->id,
            'received_by'        => Auth::id(),
            'technician_id'      => $request->technician_id ?: null,
            'purchase_date'      => $request->purchase_date,
            'warranty_start'     => $warrantyStart,
            'warranty_end'       => $warrantyEnd,
            'warranty_source'    => $request->purchase_date ? 'purchase_date' : 'manual',
            'customer_complaint' => $request->customer_complaint,
            'status'             => 'Mới tiếp nhận',
            'is_covered'         => true,
            'received_date'      => now(),
        ]);

        return redirect()->route('tech.warranties.show', $warranty->id)
            ->with('success', 'Tạo phiếu bảo hành thành công! Mã phiếu: ' . $cardCode);
    }

    public function show($id)
    {
        $warranty    = WarrantyCard::with(['customer', 'device.category', 'receiver', 'technician'])->findOrFail($id);
        $technicians = User::whereHas('role', fn($q) => $q->whereIn('role_name', ['Kỹ thuật viên', 'Quản lý', 'Admin']))->get();
        $statuses    = WarrantyCard::STATUSES;

        return view('tech.warranties.show', compact('warranty', 'technicians', 'statuses'));
    }

    public function edit($id)
    {
        $warranty    = WarrantyCard::findOrFail($id);
        $customers   = Customer::orderBy('name')->get();
        $categories  = DeviceCategory::all();
        $technicians = User::whereHas('role', fn($q) => $q->whereIn('role_name', ['Kỹ thuật viên', 'Quản lý', 'Admin']))->get();

        return view('tech.warranties.edit', compact('warranty', 'customers', 'categories', 'technicians'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'technician_note' => 'nullable|string',
            'resolution'      => 'nullable|string',
            'technician_id'   => 'nullable|exists:users,id',
        ]);

        $warranty = WarrantyCard::findOrFail($id);
        $warranty->update($request->only(['technician_note', 'resolution', 'technician_id']));

        return redirect()->route('tech.warranties.show', $id)
            ->with('success', 'Cập nhật thông tin phiếu bảo hành thành công!');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|in:' . implode(',', WarrantyCard::STATUSES),
        ]);

        $warranty = WarrantyCard::findOrFail($id);
        $warranty->update(['status' => $request->status]);

        if ($request->status === 'Hoàn thành' || $request->status === 'Đã trả khách') {
            $warranty->update(['finish_date' => now()]);
        }

        return redirect()->back()->with('success', 'Cập nhật trạng thái phiếu bảo hành thành công!');
    }

    public function destroy($id)
    {
        $warranty = WarrantyCard::findOrFail($id);
        $warranty->delete();

        return redirect()->route('tech.warranties.index')
            ->with('success', 'Đã xóa phiếu bảo hành.');
    }

    /**
     * Kiểm tra bảo hành theo serial_number (AJAX endpoint)
     */
    public function checkWarranty(Request $request)
    {
        $request->validate(['serial_number' => 'required|string']);

        $device = Device::where('serial_number', $request->serial_number)
            ->with(['category', 'customer'])
            ->first();

        if (!$device) {
            return response()->json([
                'found'   => false,
                'message' => 'Không tìm thấy thiết bị với serial này.',
            ]);
        }

        // Kiểm tra dựa trên warranty_end của devices table
        $warrantyEnd  = $device->warranty_end;
        $isWarranty   = $warrantyEnd && \Carbon\Carbon::parse($warrantyEnd)->isFuture();
        $daysLeft     = $warrantyEnd ? max(0, now()->diffInDays($warrantyEnd, false)) : 0;

        // Lịch sử phiếu bảo hành đã tạo
        $warrantyHistory = WarrantyCard::where('device_id', $device->id)
            ->orderBy('created_at', 'desc')
            ->get(['card_code', 'status', 'received_date', 'warranty_end']);

        return response()->json([
            'found'            => true,
            'device'           => [
                'serial_number' => $device->serial_number,
                'brand'         => $device->brand,
                'model'         => $device->model,
                'category'      => $device->category?->category_name,
                'customer'      => $device->customer?->name,
                'buy_date'      => $device->buy_date,
            ],
            'is_warranty'      => $isWarranty,
            'warranty_end'     => $warrantyEnd,
            'days_remaining'   => $daysLeft,
            'message'          => $isWarranty
                ? "✅ Còn bảo hành – Còn $daysLeft ngày (hết hạn: " . \Carbon\Carbon::parse($warrantyEnd)->format('d/m/Y') . ")"
                : "❌ Hết bảo hành" . ($warrantyEnd ? " (đã hết từ: " . \Carbon\Carbon::parse($warrantyEnd)->format('d/m/Y') . ")" : " (chưa có thông tin bảo hành)"),
            'warranty_history' => $warrantyHistory,
        ]);
    }
}
