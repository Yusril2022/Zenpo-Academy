<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\FukushuuTest;
use Illuminate\Http\Request;

class UserTestController extends Controller
{
    public function show(FukushuuTest $test)
    {
        $questions = $test->questions;

        return view('backend.user.test.show', compact('test', 'questions'));
    }

    public function submit(Request $request, $testId)
    {
        $user = auth()->user();
        $test = \App\Models\FukushuuTest::with('questions')->findOrFail($testId);

        $score = 0;
        $total = $test->questions->count();
        $answers = $request->input('answers', []);

        foreach ($test->questions as $question) {
            $userAnswer = $answers[$question->id] ?? null;
            $userAnswerUpper = strtoupper($userAnswer);
            $correctAnswerUpper = strtoupper($question->correct_answer);

            


            if ($userAnswer && $userAnswerUpper === $correctAnswerUpper) {
                $score++;
            }

            \App\Models\UserTestAnswer::create([
                'user_id' => $user->id,
                'fukushuu_test_id' => $test->id,
                'fukushuu_test_question_id' => $question->id,
                'answer' => $userAnswerUpper, // simpan versi uppercase agar konsisten
                'is_correct' => strtoupper(trim($userAnswer)) === strtoupper(trim(preg_replace('/\s+/', '', $question->correct_answer))),


            ]);
            
        }


        $finalScore = round(($score / max($total, 1)) * 100);

        return redirect()->route('user.fukushuu.index')
            ->with('success', "Test selesai. Skor kamu: $finalScore%");
    }
}
