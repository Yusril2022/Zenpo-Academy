<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Models\Fukushuu;
use App\Models\FukushuuMaterial;
use Illuminate\Support\Facades\Storage;


class FukushuuMaterialController extends Controller
{
    public function create($fukushuu_id)
    {
        $fukushuu = Fukushuu::findOrFail($fukushuu_id);
        return view('backend.admin.fukushuu_material.create', compact('fukushuu'));
    }

    public function store(Request $request, $fukushuu_id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,docx,pptx,zip,rar|max:20480'
        ]);

        $path = $request->file('file')->store('materi', 'public');

        FukushuuMaterial::create([
            'fukushuu_id' => $fukushuu_id,
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $path,
        ]);

        return redirect()->route('admin.fukushuu.show', $fukushuu_id)->with('success', 'Materi berhasil diunggah!');
    }

    public function edit($id)
    {
        $material = FukushuuMaterial::findOrFail($id);
        return view('backend.admin.fukushuu_material.edit', compact('material'));
    }

    public function update(Request $request, $id)
    {
        $material = FukushuuMaterial::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,docx,pptx,zip,rar|max:20480'
        ]);

        // Update file jika ada yang baru di-upload
        if ($request->hasFile('file')) {
            if ($material->file_path && Storage::exists('public/' . $material->file_path)) {
                Storage::delete('public/' . $material->file_path);
            }

            $filePath = $request->file('file')->store('materials', 'public');
            $material->file_path = $filePath;
        }

        $material->title = $request->title;
        $material->description = $request->description;
        $material->save();

        return redirect()->route('admin.fukushuu.show', $material->fukushuu_id)
            ->with('success', 'Materi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $material = FukushuuMaterial::findOrFail($id);

        if ($material->file_path && Storage::exists('public/' . $material->file_path)) {
            Storage::delete('public/' . $material->file_path);
        }

        $material->delete();

        return back()->with('success', 'Materi berhasil dihapus!');
    }
}
