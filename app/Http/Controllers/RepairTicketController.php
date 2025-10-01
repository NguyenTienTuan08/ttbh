<?php

namespace App\Http\Controllers;

use App\Models\RepairTicket;
use App\Models\Laptop;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class RepairTicketController extends Controller
{
    // Danh sách phiếu sửa chữa
    public function index()
    {
        $tickets = RepairTicket::with('laptop')->latest()->paginate(10);
        return view('admin.repair_tickets.index', compact('tickets'));
    }

    // Form tạo phiếu sửa chữa
    public function create(Request $request)
    {
        $service_tag = $request->get('service_tag');
        $technicians = User::where('role', 'Kythuat')->get();
        return view('admin.repair_tickets.create', compact('service_tag', 'technicians'));
    }

    // Lưu phiếu sửa chữa
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone'         => ['required', 'digits:10', 'exists:users,phone'],
            'service_tag'   => 'required|exists:laptops,service_tag',
            'repairs'       => 'required|array',
            'technician_id' => 'required|exists:users,id',
        ], [
            'phone.required' => 'Bạn phải nhập số điện thoại.',
            'phone.digits'   => 'Số điện thoại phải đủ 10 số.',
            'phone.exists'   => 'Số điện thoại không tồn tại trong hệ thống.',
        ]);

        $repairs = $request->repairs;
        $total = 0;

        foreach ($repairs as &$repair) {
            $repair['cost'] = floatval(str_replace('.', '', $repair['cost']));
            $total += $repair['cost'];
        }

        $data = $request->only(['customer_name', 'phone', 'address', 'email', 'service_tag', 'status', 'technician_id']);
        $data['description'] = json_encode($repairs, JSON_UNESCAPED_UNICODE);
        $data['cost'] = $total;
        $data['total_cost'] = $total;
        $data['currency'] = 'VNĐ';

        // 👇 Thêm người lập phiếu từ session
        $data['created_by'] = Auth::id();

        RepairTicket::create($data);

        return redirect()->route('admin.repair_tickets.index')->with('success', 'Thêm phiếu sửa chữa thành công!');
    }


    // Form sửa phiếu
    public function edit(RepairTicket $repair_ticket)
    {
        $repairs = json_decode($repair_ticket->description, true) ?? [];
        $technicians = User::where('role', 'Kythuat')->get();
        return view('admin.repair_tickets.edit', compact('repair_ticket', 'repairs', 'technicians'));
    }

    // Cập nhật phiếu sửa chữa
    public function update(Request $request, RepairTicket $repair_ticket)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone'         => ['required', 'digits:10', 'exists:users,phone'],
            'service_tag'   => 'required|exists:laptops,service_tag',
            'repairs'       => 'required|array',
            'technician_id' => 'required|exists:users,id',
        ], [
            'phone.required' => 'Bạn phải nhập số điện thoại.',
            'phone.digits'   => 'Số điện thoại phải đủ 10 số.',
            'phone.exists'   => 'Số điện thoại không tồn tại trong hệ thống.',
        ]);

        $repairs = $request->repairs;
        $total = 0;

        foreach ($repairs as &$repair) {
            $repair['cost'] = floatval(str_replace('.', '', $repair['cost']));
            $total += $repair['cost'];
        }

        $data = $request->only(['customer_name', 'phone', 'address', 'email', 'service_tag', 'status', 'technician_id']);
        $data['description'] = json_encode($repairs, JSON_UNESCAPED_UNICODE);
        $data['cost'] = $total;
        $data['total_cost'] = $total;

        $repair_ticket->update($data);

        return redirect()->route('admin.repair_tickets.index')->with('success', 'Cập nhật phiếu sửa chữa thành công!');
    }

    // Xóa phiếu sửa chữa
    public function destroy(RepairTicket $repair_ticket)
    {
        $repair_ticket->delete();
        return redirect()->route('admin.repair_tickets.index')->with('success', 'Xóa phiếu sửa chữa thành công!');
    }


    public function checkServiceTag(Request $request)
    {
        $serviceTag = $request->input('service_tag');
        $laptop = \App\Models\Laptop::where('service_tag', $serviceTag)->first();

        if (!$laptop) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'Service Tag không tồn tại!'
            ]);
        }

        // Kiểm tra phiếu bảo hành đã tồn tại chưa
        $hasWarrantyTicket = \App\Models\WarrantyTicket::where('service_tag', $serviceTag)->exists();

        // Kiểm tra phiếu sửa chữa đã tồn tại chưa
        $hasRepairTicket = \App\Models\RepairTicket::where('service_tag', $serviceTag)->exists();

        // Nếu còn bảo hành
        if ($laptop->warranty_end && \Carbon\Carbon::parse($laptop->warranty_end)->isFuture()) {
            if ($hasWarrantyTicket) {
                return response()->json([
                    'status' => 'warranty_exists',
                    'message' => 'Service Tag đã có phiếu bảo hành. Vui lòng không tạo thêm!',
                    'device'  => $laptop
                ]);
            }

            return response()->json([
                'status' => 'warranty_available',
                'message' => 'Máy còn trong thời hạn bảo hành. Vui lòng tạo phiếu bảo hành!',
                'device'  => $laptop
            ]);
        }

        // Nếu đã hết hạn bảo hành
        if ($hasRepairTicket) {
            return response()->json([
                'status' => 'repair_exists',
                'message' => 'Service Tag hết bảo hành, đã có phiếu sửa chữa. Không tạo thêm!!!',
                'device'  => $laptop
            ]);
        }

        return response()->json([
            'status' => 'repair_available',
            'message' => 'Máy đã hết hạn bảo hành. Vui lòng điền phiếu sửa chữa!',
            'device'  => $laptop
        ]);
    }
}
