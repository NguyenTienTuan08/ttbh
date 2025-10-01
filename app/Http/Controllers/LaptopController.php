<?php

namespace App\Http\Controllers;

use App\Models\Laptop;
use Illuminate\Http\Request;

class LaptopController extends Controller
{
    /**
     * Hiển thị danh sách laptop
     */
    public function index()
    {
        $laptops = Laptop::all();
        return view('admin.laptops.index', compact('laptops'));
    }

    /**
     * Form thêm laptop
     */
    public function create()
    {
        return view('admin.laptops.create');
    }

    /**
     * Lưu laptop mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'service_tag'    => 'required|string|size:7|regex:/^[A-Za-z0-9]+$/|unique:laptops,service_tag',
            'name'           => 'required|string|max:255',
            'cauhinh'        => 'required|string|max:255',
            'warranty_start' => 'nullable|date',
            'warranty_end'   => 'nullable|date|after_or_equal:warranty_start',
        ], [
            'service_tag.required' => 'Service Tag là bắt buộc',
            'service_tag.size'     => 'Service Tag phải đúng 7 ký tự',
            'service_tag.regex'    => 'Service Tag chỉ được chứa chữ cái và số',
            'service_tag.unique'   => 'Service Tag này đã tồn tại',
        ]);

        Laptop::create($request->all());

        return redirect()->route('admin.laptops.index')->with('success', 'Thêm Laptop thành công!');
    }

    /**
     * Form chỉnh sửa laptop
     */
    public function edit($service_tag)
    {
        $laptop = Laptop::findOrFail($service_tag);
        return view('admin.laptops.edit', compact('laptop'));
    }

    /**
     * Cập nhật laptop
     */
    public function update(Request $request, $service_tag)
    {
        $laptop = Laptop::findOrFail($service_tag);

        $request->validate([
            'name'           => 'required|string|max:255',
            'cauhinh'        => 'required|string|max:255',
            'warranty_start' => 'nullable|date',
            'warranty_end'   => 'nullable|date|after_or_equal:warranty_start',
        ]);

        $laptop->update($request->all());

        return redirect()->route('admin.laptops.index')->with('success', 'Cập nhật Laptop thành công!');
    }

    /**
     * Xóa laptop
     */
    public function destroy($service_tag)
    {
        $laptop = Laptop::findOrFail($service_tag);
        $laptop->delete();

        return redirect()->route('admin.laptops.index')->with('success', 'Xóa Laptop thành công!');
    }
}
