<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Fukushuu;
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\FukushuuMeet;
use App\Models\FukushuuTest;


class AdminFukushuuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $all_fukushuu = Fukushuu::all();
        return view('backend.admin.fukushuu.index', compact('all_fukushuu'));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = User::where('role', 'user')->get();
        $instructors = User::where('role', 'instructor')->get();

        return view('backend.admin.fukushuu.create', compact('students', 'instructors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:fukushuus,slug',
            'description' => 'nullable|string',
            'students' => 'array',
            'instructors' => 'array',
        ]);

        // Generate slug otomatis kalau kosong
        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->name);

        $fukushuu = Fukushuu::create([
            'name' => $request->name,
            'slug' => $slug,
            'description' => $request->description,
        ]);

        // Siapkan data sync: user_id => ['role' => 'student' / 'instructor']
        $syncData = [];

        if ($request->students) {
            foreach ($request->students as $studentId) {
                $syncData[$studentId] = ['role' => 'student'];
            }
        }

        if ($request->instructors) {
            foreach ($request->instructors as $instructorId) {
                $syncData[$instructorId] = ['role' => 'instructor'];
            }
        }

        // Sync data ke pivot table (replace existing)
        $fukushuu->users()->sync($syncData);

        return redirect()->route('admin.fukushuu.index')->with('success', 'Fukushuu created successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $fukushuu = Fukushuu::with(['users'])->findOrFail($id);

        $fukushuu = Fukushuu::with(['users', 'tests'])->findOrFail($id);


        $fukushuu = Fukushuu::with(['instructors', 'students'])->findOrFail($id);
        return view('backend.admin.fukushuu.show', compact('fukushuu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $fukushuu = Fukushuu::findOrFail($id);
        $students = User::where('role', 'user')->get();
        $instructors = User::where('role', 'instructor')->get();

        $selectedStudents = $fukushuu->users()->wherePivot('role', 'student')->pluck('user_id')->toArray();
        $selectedInstructors = $fukushuu->users()->wherePivot('role', 'instructor')->pluck('user_id')->toArray();

        return view('backend.admin.fukushuu.edit', compact('fukushuu', 'students', 'instructors', 'selectedStudents', 'selectedInstructors'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:fukushuus,slug,' . $id,
            'description' => 'nullable|string',
            'students' => 'array',
            'instructors' => 'array',
        ]);

        $fukushuu = Fukushuu::findOrFail($id);

        $fukushuu->update([
            'name' => $request->name,
            'slug' => $request->slug ? Str::slug($request->slug) : Str::slug($request->name),
            'description' => $request->description,
        ]);

        // Sync ulang users berdasarkan role
        $syncData = [];

        if ($request->students) {
            foreach ($request->students as $studentId) {
                $syncData[$studentId] = ['role' => 'student'];
            }
        }

        if ($request->instructors) {
            foreach ($request->instructors as $instructorId) {
                $syncData[$instructorId] = ['role' => 'instructor'];
            }
        }

        $fukushuu->users()->sync($syncData);

        return redirect()->route('admin.fukushuu.index')->with('success', 'Fukushuu updated successfully!');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function storeMeet(Request $request, $fukushuu_id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'meeting_link' => 'required|url',
            'scheduled_at' => 'required|date',
            'description' => 'nullable|string',
        ]);

        FukushuuMeet::create([
            'fukushuu_id' => $fukushuu_id,
            'title' => $request->title,
            'meeting_link' => $request->meeting_link,
            'scheduled_at' => $request->scheduled_at,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Meeting berhasil ditambahkan.');
    }

    public function showResults($testId)
{
    // Ambil test berdasarkan ID
    $test = FukushuuTest::with(['answers', 'answers.user', 'answers.question'])
        ->findOrFail($testId);

    // Kelompokkan jawaban berdasarkan user_id
    $groupedAnswers = $test->answers->groupBy('user_id');

    // Proses skor dan detail jawaban
    $groupedAnswers->transform(function ($answers) {
        $totalQuestions = $answers->count();
        $correctAnswers = $answers->filter(function ($answer) {
            // Bandingkan jawaban dengan yang benar
            return $answer->answer == $answer->question->correct_answer;
        });

        $score = round(($correctAnswers->count() / max($totalQuestions, 1)) * 100);
        return [
            'totalQuestions' => $totalQuestions,
            'correctAnswers' => $correctAnswers->count(),
            'score' => $score,
            'answers' => $answers
        ];
    });

    // Kirim ke view
    return view('backend.admin.fukushuu_test.result', compact('test', 'groupedAnswers'));
}

}
