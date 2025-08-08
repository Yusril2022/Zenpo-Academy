<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fukushuu;
use App\Models\FukushuuTest;

class FukushuuTestController extends Controller
{
    public function create($fukushuu_id)
    {
        $fukushuu = Fukushuu::findOrFail($fukushuu_id);
        return view('backend.admin.fukushuu_test.create', compact('fukushuu'));
    }

    public function store(Request $request, $fukushuu_id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        FukushuuTest::create([
            'fukushuu_id' => $fukushuu_id,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.fukushuu.show', $fukushuu_id)->with('success', 'Test created!');
    }

    public function show($id)
    {
        $test = FukushuuTest::with('questions', 'fukushuu')->findOrFail($id);
        return view('backend.admin.fukushuu_test.show', compact('test'));
    }

    public function edit($id)
    {
        $test = FukushuuTest::findOrFail($id);
        return view('backend.admin.fukushuu_test.edit', compact('test'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $test = FukushuuTest::findOrFail($id);
        $test->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('fukushuu.test.show', $test->id)->with('success', 'Test berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $test = FukushuuTest::findOrFail($id);
        $test->delete();

        return redirect()->route('admin.fukushuu.show', $test->fukushuu_id)->with('success', 'Test berhasil dihapus!');
    }

    public function results($id)
    {
        $test = \App\Models\FukushuuTest::with('questions')->findOrFail($id);

        $groupedAnswers = \App\Models\UserTestAnswer::with(['user', 'question'])
            ->where('fukushuu_test_id', $id)
            ->get()
            ->groupBy('user_id');

        return view('backend.admin.fukushuu_test.results', compact('test', 'groupedAnswers'));
    }
}
