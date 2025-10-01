<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\WarrantyTicket;
use App\Models\RepairTicket;
use App\Models\Laptop;
use App\Models\User;

class MemberController extends Controller
{
    public function dashboard()
    {
        $userId = Auth::id();

        $warranties = WarrantyTicket::where('created_by', $userId)->latest()->get();
        $repairs = RepairTicket::where('created_by', $userId)->latest()->get();

        return view('member.dashboard', compact('warranties', 'repairs'));
    }

    public function checkServiceTagForm()
    {
        return view('member.check_service_tag');
    }

    public function createWarranty($service_tag = null)
    {
        $laptop = null;
        if ($service_tag) {
            $laptop = Laptop::where('service_tag', $service_tag)->first();
        }

        $technicians = User::where('role', 'Kythuat')->get();
        return view('member.warranty_tickets.create_warranty', compact('laptop', 'service_tag', 'technicians'));
    }

    public function storeWarranty(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => [
                'required',
                'digits:10',           // đúng 10 số
                'exists:users,phone'   // tồn tại trong bảng users
            ],
            'address'       => 'nullable|string|max:255',
            'email'         => 'nullable|email|max:255',
            'service_tag'   => 'required|string|max:7',
            'technician_id' => 'required|exists:users,id',
            'description'   => 'nullable|string',
            'status'        => 'required|string',
        ], [
            'phone.required' => 'Bạn phải nhập số điện thoại.',
            'phone.digits'   => 'Số điện thoại phải đủ 10 số.',
            'phone.exists'   => 'Số điện thoại không tồn tại.',
        ]);
        // 👉 Check không cho thành viên nhập số điện thoại admin
        $userPhone = User::where('phone', $request->phone)->first();
        if (Auth::user()->role === 'Thanhvien' && $userPhone && $userPhone->role === 'Admin') {
            return back()
                ->withErrors(['phone' => '❌ Bạn không được phép nhập số điện thoại của Admin!'])
                ->withInput();
        }
        $serviceTag = $request->service_tag;
        $laptop     = Laptop::where('service_tag', $serviceTag)->first();

        if (!$laptop) {
            return redirect()->back()
                ->withErrors(['service_tag' => '❌ Service Tag không tồn tại trong hệ thống!'])
                ->withInput();
        }

        $today      = \Carbon\Carbon::today();
        $hasWarranty = WarrantyTicket::where('service_tag', $serviceTag)->exists();
        $hasRepair   = RepairTicket::where('service_tag', $serviceTag)->exists();

        // ✅ Máy còn bảo hành
        if (\Carbon\Carbon::parse($laptop->warranty_end)->gte($today)) {
            if ($hasWarranty) {
                return redirect()->back()
                    ->withErrors(['service_tag' => '⚠ Máy còn bảo hành, đã có phiếu bảo hành. Không cho phép lưu thêm!'])
                    ->withInput();
            }
            if ($hasRepair) {
                return redirect()->back()
                    ->withErrors(['service_tag' => '⚠ Máy còn bảo hành nhưng đã có phiếu sửa chữa. Không cho phép lưu thêm!'])
                    ->withInput();
            }

            // 👉 Hợp lệ: còn bảo hành & chưa có phiếu
            WarrantyTicket::create([
                'created_by'    => $request->created_by,
                'customer_name' => $request->customer_name,
                'phone'         => $request->phone,
                'address'       => $request->address,
                'email'         => $request->email,
                'service_tag'   => $serviceTag,
                'technician_id' => $request->technician_id,
                'description'   => $request->description,
                'status'        => $request->status,
            ]);

            return redirect()->route('member.dashboard')
                ->with('success', '✅ Phiếu bảo hành đã được tạo thành công!');
        }

        // ❌ Máy đã hết bảo hành
        if ($hasRepair) {
            return redirect()->back()
                ->withErrors(['service_tag' => '⚠ Mã service tag này đã có phiếu sửa chữa. Vui lòng không tạo lại!'])
                ->withInput();
        }

        return redirect()->back()
            ->withErrors(['service_tag' => '❌ Máy đã hết bảo hành. <a href="' . route('member.repair.create', $serviceTag) . '">Nhấn vào đây để tạo phiếu sửa chữa</a>.'])
            ->withInput();
    }

    public function createRepair($service_tag = null)
    {
        $laptop = null;
        if ($service_tag) {
            $laptop = Laptop::where('service_tag', $service_tag)->first();
        }

        $technicians = User::where('role', 'Kythuat')->get();
        return view('member.repair_tickets.create_repair', compact('laptop', 'service_tag', 'technicians'));
    }

    public function storeRepair(Request $request)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:255',
            'phone' => [
                'required',
                'digits:10',           // đúng 10 số
                'exists:users,phone'   // tồn tại trong bảng users
            ],
            'address'        => 'nullable|string|max:255',
            'email'          => 'nullable|email|max:255',
            'service_tag'    => 'required|string|size:7|exists:laptops,service_tag',
            'technician_id'  => 'required|exists:users,id',
            'repairs'        => 'required|array|min:1',
            'repairs.*.description' => 'required|string',
            'repairs.*.cost'        => 'required|numeric|min:0',
            'status'         => 'required|string',
        ], [
            'phone.required' => 'Bạn phải nhập số điện thoại.',
            'phone.digits'   => 'Số điện thoại phải đủ 10 số.',
            'phone.exists'   => 'Số điện thoại không tồn tại.',
        ]);
        // 👉 Check không cho thành viên nhập số điện thoại admin
        $userPhone = User::where('phone', $request->phone)->first();
        if (Auth::user()->role === 'Thanhvien' && $userPhone && $userPhone->role === 'Admin') {
            return back()
                ->withErrors(['phone' => '❌ Bạn không được phép nhập số điện thoại của Admin!'])
                ->withInput();
        }
        $serviceTag = $request->service_tag;
        $laptop     = Laptop::where('service_tag', $serviceTag)->first();

        if (!$laptop) {
            return redirect()->back()
                ->withErrors(['service_tag' => '❌ Service Tag không tồn tại trong hệ thống!'])
                ->withInput();
        }

        $today       = \Carbon\Carbon::today();
        $hasWarranty = WarrantyTicket::where('service_tag', $serviceTag)->exists();
        $hasRepair   = RepairTicket::where('service_tag', $serviceTag)->exists();

        // ✅ Máy còn bảo hành
        if (\Carbon\Carbon::parse($laptop->warranty_end)->gte($today)) {
            if ($hasWarranty) {
                return redirect()->back()
                    ->withErrors(['service_tag' => '⚠ Máy còn bảo hành, Service Tag này đã có phiếu bảo hành!'])
                    ->withInput();
            }
            return redirect()->back()
                ->withErrors(['service_tag' => '⚠ Máy còn bảo hành, vui lòng nhấn "Tạo Phiếu Bảo Hành"!'])
                ->withInput();
        }

        // ❌ Máy đã hết bảo hành
        if ($hasRepair) {
            return redirect()->back()
                ->withErrors(['service_tag' => '⚠ Máy đã hết bảo hành, Service Tag này đã có phiếu sửa chữa!'])
                ->withInput();
        }

        // 👉 Máy hết bảo hành, chưa có phiếu sửa chữa → tạo mới
        $totalCost = collect($request->repairs)->sum(fn($repair) => floatval($repair['cost']));

        RepairTicket::create([
            'created_by'    => $request->created_by ?? Auth::id(),
            'customer_name' => $request->customer_name,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'email'         => $request->email,
            'service_tag'   => $serviceTag,
            'technician_id' => $request->technician_id,
            'status'        => $request->status,
            'description'   => json_encode($request->repairs, JSON_UNESCAPED_UNICODE),
            'cost'          => $totalCost,
            'total_cost'    => $totalCost,
            'currency'      => 'VNĐ',
        ]);

        return redirect()->route('member.dashboard')
            ->with('success', '✅ Phiếu sửa chữa đã được tạo thành công!');
    }


    public function checkServiceTag(Request $request)
    {
        $request->validate([
            'service_tag' => 'required|string|max:7'
        ]);

        $serviceTag = $request->service_tag;
        $laptop     = Laptop::where('service_tag', $serviceTag)->first();

        if (!$laptop) {
            return response()->json([
                'status'  => 'error',
                'message' => '❌ Service Tag không tồn tại trong hệ thống!'
            ]);
        }

        $today       = \Carbon\Carbon::today();
        $hasWarranty = WarrantyTicket::where('service_tag', $serviceTag)->exists();
        $hasRepair   = RepairTicket::where('service_tag', $serviceTag)->exists();

        // 👉 Máy còn bảo hành
        if (\Carbon\Carbon::parse($laptop->warranty_end)->gte($today)) {
            if ($hasWarranty) {
                return response()->json([
                    'status'  => 'valid_with_warranty_ticket',
                    'message' => '⚠ Máy còn bảo hành, Service Tag này đã có phiếu bảo hành!',
                    'laptop'  => $laptop
                ]);
            }
            if ($hasRepair) {
                return response()->json([
                    'status'  => 'valid_with_repair_ticket',
                    'message' => '⚠ Máy còn bảo hành nhưng đã có phiếu sửa chữa!',
                    'laptop'  => $laptop
                ]);
            }

            // ✅ Chưa có phiếu nào
            return response()->json([
                'status'  => 'valid_no_ticket',
                'message' => '✅ Máy còn bảo hành, vui lòng tạo phiếu bảo hành.',
                'laptop'  => $laptop
            ]);
        }

        // 👉 Máy đã hết bảo hành
        if ($hasRepair) {
            return response()->json([
                'status'  => 'expired_with_ticket',
                'message' => '⚠ Máy đã hết bảo hành và đã có phiếu sửa chữa!',
                'laptop'  => $laptop
            ]);
        }

        return response()->json([
            'status'  => 'expired_no_ticket',
            'message' => '❌ Máy đã hết bảo hành. Vui lòng tạo phiếu sửa chữa.',
            'laptop'  => $laptop
        ]);
    }

    public function showWarranty($id)
    {
        $warranty = WarrantyTicket::with('technician')->findOrFail($id);
        return view('member.show_warranty', compact('warranty'));
    }

    public function showRepair($id)
    {
        $repair = RepairTicket::with('technician')->findOrFail($id);
        return view('member.show_repair', compact('repair'));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('member.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $user->update($request->only(['name', 'email', 'phone', 'address']));

        return back()->with('success', 'Cập nhật thông tin thành công!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        // Kiểm tra mật khẩu hiện tại (plain text)
        if ($request->current_password !== $user->password) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        // Lưu mật khẩu mới (plain text)
        $user->update([
            'password' => $request->new_password,
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }

    public function updateStatus(Request $request, $id)
    {
        $repair = RepairTicket::findOrFail($id);
        $repair->status = $request->status;
        $repair->save();

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công!');
    }

    public function updateWarrantyStatus(Request $request, $id)
    {
        $warranty = WarrantyTicket::findOrFail($id);
        $warranty->status = $request->status;
        $warranty->save();

        return redirect()->back()->with('success', 'Cập nhật trạng thái phiếu bảo hành thành công!');
    }
}
