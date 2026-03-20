<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::withCount('parts')->paginate(15);
        return view('admin.suppliers.index', compact('suppliers'));
    }

    public function create()
    {
        return view('admin.suppliers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

        Supplier::create($request->all());

        return redirect()->route('admin.suppliers.index')->with('success', 'Thêm nhà cung cấp mới thành công!');
    }

    public function edit(Supplier $supplier)
    {
        return view('admin.suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $supplier->update($request->all());

        return redirect()->route('admin.suppliers.index')->with('success', 'Cập nhật thông tin nhà cung cấp thành công!');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->parts()->count() > 0) {
            return redirect()->back()->with('error', 'Không thể xóa nhà cung cấp đang có linh kiện trong kho!');
        }

        $supplier->delete();
        return redirect()->route('admin.suppliers.index')->with('success', 'Đã xóa nhà cung cấp thành công!');
    }
}
