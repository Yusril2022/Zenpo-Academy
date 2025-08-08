<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class AdminInstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all_instructors = User::where('role', 'instructor')->latest()->get();
        return view('backend.admin.instructor.index', compact('all_instructors'));
    }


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

    public function instructorActive(Request $request){
        $active_instructor = User::where('status', '1')->where('role', 'instructor')->latest()->get();
        return view('backend.admin.instructor.active', compact('active_instructor'));
    }

    // Show form untuk tambah instructor
public function create()
{
    return view('backend.admin.instructor.create');
}

// Simpan instructor baru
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
        'role'       => 'instructor',
        'status'     => 1, // default aktif
    ]);

    return redirect()->route('admin.instructor.index')->with('success', 'Instructor berhasil ditambahkan!');
}



}
