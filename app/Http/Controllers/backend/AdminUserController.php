<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    /**
     * Tampilkan semua student.
     */
    public function index()
    {
        $all_users = User::where('role', 'user')->latest()->get();
        return view('backend.admin.user.index', compact('all_users'));
    }

    /**
     * Update status student (aktif/nonaktif).
     */
    public function updateStatus(Request $request)
    {
        $user = User::find($request->user_id);
        if ($user) {
            $user->status = $request->status;
            $user->save();

            return response()->json(['success' => true, 'message' => 'User status updated successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'User not found!']);
    }

    /**
     * Tampilkan student yang status-nya aktif.
     */
    public function userActive(Request $request)
    {
        $active_users = User::where('status', '1')->where('role', 'user')->latest()->get();
        return view('backend.admin.user.active', compact('active_users'));
    }

    /**
     * Tampilkan form tambah student.
     */
    public function create()
    {
        return view('backend.admin.user.create');
    }

    /**
     * Simpan data student baru.
     */
    public function store(Request $request)
{
    $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name'  => 'required|string|max:255',
        'name'       => 'required|string|max:255',
        'noreg'      => 'required|string|max:50|unique:users,noreg',
        'email'      => 'required|email|unique:users,email',
        'password'   => 'required|string|min:6',
    ]);

    User::create([
        'first_name' => $request->first_name,
        'last_name'  => $request->last_name,
        'name'       => $request->name,
        'noreg'      => $request->noreg,
        'email'      => $request->email,
        'password'   => bcrypt($request->password),
        'role'       => 'user',
        'status'     => 1, // default aktif
    ]);

    return redirect()->route('admin.user.index')->with('success', 'Student berhasil ditambahkan!');
}

}
