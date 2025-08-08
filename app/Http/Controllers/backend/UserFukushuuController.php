<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fukushuu;


class UserFukushuuController extends Controller
{
    public function index()
    {
        // Ambil user yang sedang login
        $user = auth()->user();

        // Ambil Fukushuu yang diikuti user (melalui relasi belongsToMany di model Fukushuu)
        $fukushuus = $user->fukushuus()->with(['materials', 'meets', 'tests'])->latest()->get();


        return view('backend.user.fukushuu.index', compact('fukushuus'));
    }

    public function show($slug)
    {
        $fukushuu = Fukushuu::where('slug', $slug)
            ->with(['materials', 'meets', 'tests'])
            ->firstOrFail();

        return view('backend.user.fukushuu.show', compact('fukushuu'));
    }

    

    
}
