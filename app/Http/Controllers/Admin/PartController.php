<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Part;
use Illuminate\Http\Request;

class PartController extends Controller
{
    public function index()
    {
        $parts = Part::orderBy('stock', 'asc')->paginate(10);
        return view('admin.parts.index', compact('parts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'part_code' => 'required|string|unique:parts',
            'part_name' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Part::create($request->all());

        return redirect()->back()->with('success', 'Thêm linh kiện thành công!');
    }
}
