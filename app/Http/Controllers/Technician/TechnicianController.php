<?php

namespace App\Http\Controllers\Technician;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WarrantyTicket;
use App\Models\RepairTicket;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TechnicianController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();

        // Lấy phiếu bảo hành của kỹ thuật viên
        $warranties = WarrantyTicket::where('technician_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Lấy phiếu sửa chữa của kỹ thuật viên
        $repairs = RepairTicket::where('technician_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('technician.dashboard', compact('warranties', 'repairs'));
    }

    public function showWarranty($id)
    {
        $warranty = WarrantyTicket::with(['laptop', 'creator'])->findOrFail($id);
        return view('technician.warranty.show', compact('warranty'));
    }

    public function showRepair($id)
    {
        $repair = RepairTicket::with(['creator'])->findOrFail($id);
        return view('technician.repair.show', compact('repair'));
    }

    public function updateWarrantyStatus(Request $request, $id)
    {
        $warranty = \App\Models\WarrantyTicket::findOrFail($id);
        $warranty->status = $request->status;
        $warranty->save();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái phiếu bảo hành thành công!'
        ]);
    }

    public function updateRepairStatus(Request $request, $id)
    {
        $repair = \App\Models\RepairTicket::findOrFail($id);
        $repair->status = $request->status;
        $repair->save();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật trạng thái phiếu sửa chữa thành công!'
        ]);
    }

    public function profile()
    {
        $user = auth()->user();
        return view('technician.profile', compact('user'));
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

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật hồ sơ thành công!',
            'data' => $user
        ]);
    }


    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = auth()->user();

        // Kiểm tra mật khẩu hiện tại (plain text)
        if ($request->current_password !== $user->password) {
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu hiện tại không đúng'
            ]);
        }

        // Lưu mật khẩu mới (plain text)
        $user->update([
            'password' => $request->new_password,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đổi mật khẩu thành công!'
        ]);
    }
}
