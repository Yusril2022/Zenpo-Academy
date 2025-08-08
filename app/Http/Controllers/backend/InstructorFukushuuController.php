<?php

namespace App\Http\Controllers\backend;

use App\Models\Fukushuu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InstructorFukushuuController
{
    public function index()
    {
        // Menampilkan semua Fukushuu yang diampu oleh instructor
        $fukushuus = Fukushuu::whereHas('instructors', function ($query) {
            $query->where('user_id', Auth::id());
        })->get();

        return view('backend.instructor.fukushuu.index', compact('fukushuus'));
    }

    public function show($id)
{
    $fukushuu = Fukushuu::where('id', $id)
        ->whereHas('instructors', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->with(['materials', 'meets', 'tests', 'students'])
        ->firstOrFail();

    return view('backend.instructor.fukushuu.show', compact('fukushuu'));
}
}
