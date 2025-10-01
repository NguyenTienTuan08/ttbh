<?php

namespace App\Http\Controllers;

use App\Models\WarrantyTicket;
use App\Models\Laptop;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class WarrantyTicketController extends Controller
{
    public function index()
    {
        $tickets = WarrantyTicket::with('laptop')->latest()->paginate(10);
        return view('admin.warranty_tickets.index', compact('tickets'));
    }

    public function create()
    {
        $technicians = User::where('role', 'Kythuat')->get();
        $laptops = Laptop::all();
        return view('admin.warranty_tickets.create', compact('technicians', 'laptops'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => [
                'required',
                'digits:10', // bắt buộc đúng 10 số
                'exists:users,phone' // kiểm tra trong bảng users
            ],
            'address' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'service_tag'   => 'required|string|max:7|exists:laptops,service_tag|unique:warranty_tickets,service_tag',
            'status' => 'required|string',
            'description'   => 'nullable|string',
            'technician_id' => 'required|exists:users,id',
        ],  [
            'phone.required' => 'Bạn phải nhập số điện thoại.',
            'phone.digits'   => 'Số điện thoại phải đủ 10 số.',
            'phone.exists'   => 'Số điện thoại không tồn tại.',
        ]);
        $data['created_by'] = Auth::id();
        WarrantyTicket::create($data);

        return redirect()->route('admin.warranty_tickets.index')
            ->with('success', 'Tạo phiếu bảo hành thành công!');
    }

    public function edit(WarrantyTicket $warranty_ticket)
    {
        $laptops = Laptop::all();
        $technicians = User::where('role', 'Kythuat')->get();
        return view('admin.warranty_tickets.edit', compact('warranty_ticket', 'laptops', 'technicians'));
    }

    public function update(Request $request, WarrantyTicket $warranty_ticket)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => [
                'required',
                'digits:10', // bắt buộc đúng 10 số
                'exists:users,phone' // kiểm tra trong bảng users
            ],
            'address'       => 'nullable|string|max:255',
            'email'         => 'nullable|email|max:255',
            'service_tag'   => 'required|exists:laptops,service_tag',
            'description'   => 'nullable|string',
            'status' => 'required|in:Chờ Xử Lý,Đang Xử Lý,Hoàn Thành,Đã Huỷ,Đã Trả Máy,Chưa Trả Máy',
            'technician_id' => 'required|exists:users,id',
        ], [
            'phone.required' => 'Bạn phải nhập số điện thoại.',
            'phone.digits'   => 'Số điện thoại phải đủ 10 số.',
            'phone.exists'   => 'Số điện thoại không tồn tại.',
        ]);

        $warranty_ticket->update($data);

        return redirect()->route('admin.warranty_tickets.index')
            ->with('success', 'Cập nhật phiếu bảo hành thành công!');
    }


    public function destroy(WarrantyTicket $warranty_ticket)
    {
        $warranty_ticket->delete();
        return redirect()->route('admin.warranty_tickets.index')->with('success', 'Xoá phiếu bảo hành thành công!');
    }

    public function checkServiceTag($service_tag)
    {
        $laptop = Laptop::where('service_tag', $service_tag)->first();

        if (!$laptop) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không tìm thấy Service Tag này!'
            ]);
        }

        $today = \Carbon\Carbon::today();

        if ($laptop->warranty_end && $laptop->warranty_end < $today) {
            return response()->json([
                'status' => 'expired',
                'message' => 'Hết bảo hành. Vui lòng tạo Phiếu Sửa Chữa.',
                'redirect' => route('admin.repair_tickets.create', ['service_tag' => $service_tag])
            ]);
        }

        return response()->json([
            'status' => 'valid',
            'message' => 'Còn bảo hành',
            'laptop' => $laptop
        ]);
    }
    public function checkDuplicate($serviceTag)
    {
        $exists = WarrantyTicket::where('service_tag', $serviceTag)->exists();

        return response()->json(['exists' => $exists]);
    }
}
