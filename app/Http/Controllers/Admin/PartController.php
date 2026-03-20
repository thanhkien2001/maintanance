<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index()
    {
        $parts = Part::with('supplier')->orderBy('stock', 'asc')->paginate(10);
        $suppliers = \App\Models\Supplier::all();
        return view('admin.parts.index', compact('parts', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'part_code' => 'required|string|unique:parts',
            'part_name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $part = Part::create($request->all());

        \App\Models\InventoryLog::create([
            'part_id' => $part->id,
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'old_stock' => 0,
            'new_stock' => $part->stock,
            'change_amount' => $part->stock,
            'type' => 'import',
            'reason' => 'Nhập kho lần đầu'
        ]);

        return redirect()->route('admin.parts.index')->with('success', 'Thêm linh kiện thành công!');
    }

    public function edit(Part $part)
    {
        $suppliers = \App\Models\Supplier::all();
        return view('admin.parts.edit', compact('part', 'suppliers'));
    }

    public function update(Request $request, Part $part)
    {
        $request->validate([
            'part_code' => 'required|string|unique:parts,part_code,' . $part->id,
            'part_name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $oldStock = $part->stock;
        $part->update($request->all());
        $newStock = $part->stock;

        if ($oldStock != $newStock) {
            \App\Models\InventoryLog::create([
                'part_id' => $part->id,
                'user_id' => \Illuminate\Support\Facades\Auth::id(),
                'old_stock' => $oldStock,
                'new_stock' => $newStock,
                'change_amount' => $newStock - $oldStock,
                'type' => 'adjustment',
                'reason' => 'Điều chỉnh kho thủ công'
            ]);
        }

        return redirect()->route('admin.parts.index')->with('success', 'Cập nhật linh kiện thành công!');
    }

    public function destroy(Part $part)
    {
        // Kiểm tra xem linh kiện đã được sử dụng trong phiếu nào chưa
        if ($part->repairDetails()->count() > 0) {
            return redirect()->back()->with('error', 'Không thể xóa linh kiện đã có trong lịch sử sửa chữa!');
        }

        $part->delete();
        return redirect()->route('admin.parts.index')->with('success', 'Xóa linh kiện thành công!');
    }
}
