<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FukushuuTest;
use App\Models\FukushuuTestQuestion;

class FukushuuTestQuestionController extends Controller
{
    public function create($test_id)
    {
        $test = FukushuuTest::findOrFail($test_id);
        return view('backend.admin.fukushuu_test_question.create', compact('test'));
    }

    public function store(Request $request, $testId)
    {
        $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D',
        ]);

        FukushuuTestQuestion::create([
            'fukushuu_test_id' => $testId,
            'question' => $request->question,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_answer' => $request->correct_answer,
        ]);

        return redirect()->route('admin.fukushuu.test.show', $testId)->with('success', 'Soal berhasil ditambahkan!');
    }

    public function edit($testId, $questionId)
    {
        $test = FukushuuTest::findOrFail($testId);
        $question = FukushuuTestQuestion::findOrFail($questionId);
        return view('backend.admin.fukushuu_test_question.edit', compact('test', 'question'));
    }

    public function update(Request $request, $testId, $questionId)
    {
        $request->validate([
            'question' => 'required|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_answer' => 'required|in:A,B,C,D',
        ]);

        $question = FukushuuTestQuestion::findOrFail($questionId);
        $question->update([
            'question' => $request->question,
            'option_a' => $request->option_a,
            'option_b' => $request->option_b,
            'option_c' => $request->option_c,
            'option_d' => $request->option_d,
            'correct_answer' => $request->correct_answer,
        ]);

        return redirect()->route('admin.fukushuu.test.show', $testId)->with('success', 'Soal berhasil diperbarui!');
    }

    public function destroy($test_id, $question_id)
    {
        $question = FukushuuTestQuestion::where('fukushuu_test_id', $test_id)
            ->where('id', $question_id)
            ->firstOrFail();

        $question->delete();

        return redirect()->route('admin.fukushuu.test.show', $test_id)->with('success', 'Soal berhasil dihapus.');
    }




    // Nanti bisa ditambahkan store, edit, update, destroy dsb
}
