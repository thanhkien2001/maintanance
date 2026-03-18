<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeviceCategory;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = DeviceCategory::withCount('devices')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|string|max:255|unique:device_categories',
        ]);

        DeviceCategory::create($request->all());

        return redirect()->back()->with('success', 'Thêm danh mục thành công!');
    }

    public function destroy($id)
    {
        $category = DeviceCategory::findOrFail($id);
        if ($category->devices()->count() > 0) {
            return redirect()->back()->with('error', 'Không thể xóa danh mục đang có thiết bị!');
        }
        $category->delete();
        return redirect()->back()->with('success', 'Xóa danh mục thành công!');
    }
}
