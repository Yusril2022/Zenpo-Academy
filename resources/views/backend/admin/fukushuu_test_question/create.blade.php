@extends('backend.admin.master')

@section('content')
<div class="page-content">
    @include('backend.section.breadcrumb', [
        'title' => 'Tambah Soal',
        'sub_title' => $test->title
    ])

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.fukushuu.test.question.store', $test->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="question" class="form-label">Pertanyaan</label>
                    <textarea name="question" class="form-control" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label for="option_a" class="form-label">Pilihan A</label>
                    <input type="text" name="option_a" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="option_b" class="form-label">Pilihan B</label>
                    <input type="text" name="option_b" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="option_c" class="form-label">Pilihan C</label>
                    <input type="text" name="option_c" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="option_d" class="form-label">Pilihan D</label>
                    <input type="text" name="option_d" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="correct_answer" class="form-label">Jawaban Benar</label>
                    <select name="correct_answer" class="form-control" required>
                        <option value="">Pilih jawaban</option>
                        <option value="A">A</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                        <option value="D">D</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Soal</button>
            </form>
        </div>
    </div>
</div>
@endsection
