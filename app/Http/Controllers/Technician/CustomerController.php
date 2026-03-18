<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::orderBy('created_at', 'desc')->paginate(10);
        return view('tech.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('tech.customers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:customers,phone',
            'email' => 'nullable|email|unique:customers,email',
            'address' => 'nullable|string',
        ]);

        Customer::create($request->all());

        return redirect()->route('tech.customers.index')->with('success', 'Thêm khách hàng thành công!');
    }

    public function edit($id)
    {
        $customer = Customer::findOrFail($id);
        return view('tech.customers.edit', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|unique:customers,phone,' . $id,
            'email' => 'nullable|email|unique:customers,email,' . $id,
        ]);

        $customer = Customer::findOrFail($id);
        $customer->update($request->all());

        return redirect()->route('tech.customers.index')->with('success', 'Cập nhật khách hàng thành công!');
    }
}
