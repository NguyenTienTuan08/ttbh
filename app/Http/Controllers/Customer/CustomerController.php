<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\WarrantyTicket;
use App\Models\RepairTicket;
use App\Models\Laptop;
use Carbon\Carbon;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        $warranties = WarrantyTicket::where('phone', $user->phone)->latest()->get();
        $repairs    = RepairTicket::where('phone', $user->phone)->latest()->get();

        return view('customer.dashboard', compact('warranties', 'repairs'));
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

        $today       = Carbon::today();
        $hasWarranty = WarrantyTicket::where('service_tag', $serviceTag)->exists();
        $hasRepair   = RepairTicket::where('service_tag', $serviceTag)->exists();

        // 👉 Máy còn bảo hành
        if (Carbon::parse($laptop->warranty_end)->gte($today)) {
            return response()->json([
                'status'  => 'warranty',
                'message' => '✅ Sản phẩm còn trong thời gian bảo hành.',
                'laptop'  => [
                    'name'         => $laptop->name,
                    'service_tag'  => $laptop->service_tag,
                    'cauhinh'        => $laptop->cauhinh,
                    'warranty_end' => Carbon::parse($laptop->warranty_end)->format('d/m/Y'),
                ],
                'tickets' => [
                    'warranty' => $hasWarranty,
                    'repair'   => $hasRepair,
                ]
            ]);
        }

        // 👉 Máy đã hết bảo hành
        return response()->json([
            'status'  => 'expired',
            'message' => '❌ Sản phẩm đã hết bảo hành.',
            'laptop'  => [
                'name'         => $laptop->name,
                'service_tag'  => $laptop->service_tag,
                'cauhinh'        => $laptop->cauhinh,
                'warranty_end' => Carbon::parse($laptop->warranty_end)->format('d/m/Y'),
            ],
            'tickets' => [
                'warranty' => $hasWarranty,
                'repair'   => $hasRepair,
            ]
        ]);
    }

    public function index()
    {
        $user = Auth::user();
        return view('customer.profile', compact('user'));
    }

    // Cập nhật hồ sơ
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        return back()->with('success', 'Cập nhật hồ sơ thành công!');
    }

    // Đổi mật khẩu (plain text theo code bạn đang dùng)
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|min:6|confirmed',
        ]);

        $user = Auth::user();

        if ($request->current_password !== $user->password) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        $user->update([
            'password' => $request->new_password,
        ]);

        return back()->with('success', 'Đổi mật khẩu thành công!');
    }
    public function showWarranty($id)
    {
        $ticket = WarrantyTicket::with('laptop')->findOrFail($id);
        return view('customer.warranty_show', compact('ticket'));
    }

    public function showRepair($id)
    {
        $ticket = RepairTicket::with('laptop')->findOrFail($id);
        return view('customer.repair_show', compact('ticket'));
    }

    public function payCash($id)
    {
        $ticket = RepairTicket::findOrFail($id);
        $ticket->status = 'Chờ Kiểm Tra Thanh Toán';
        $ticket->save();

        return redirect()->back()->with('success', 'Thanh toán tiền mặt thành công!');
    }

    public function payTransfer($id)
    {
        $ticket = RepairTicket::findOrFail($id);
        $ticket->status = 'Chờ Kiểm Tra Thanh Toán';
        $ticket->save();

        return redirect()->back()->with('success', 'Thanh toán chuyển khoản đã ghi nhận!');
    }
}
