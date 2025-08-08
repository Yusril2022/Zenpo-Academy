@extends('backend.admin.master')

@section('content')
<div class="page-content">
    @include('backend.section.breadcrumb', [
        'title' => 'Edit Soal',
        'sub_title' => $test->title
    ])

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.fukushuu.test.question.update', [$test->id, $question->id]) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Pertanyaan</label>
                    <textarea name="question" class="form-control" rows="3" required>{{ $question->question }}</textarea>
                </div>

                @foreach(['a', 'b', 'c', 'd'] as $option)
                <div class="mb-3">
                    <label>Pilihan {{ strtoupper($option) }}</label>
                    <input type="text" name="option_{{ $option }}" class="form-control" required value="{{ $question->{'option_'.$option} }}">
                </div>
                @endforeach

                <div class="mb-3">
                    <label>Jawaban Benar</label>
                    <select name="correct_answer" class="form-control" required>
                        @foreach(['A','B','C','D'] as $ans)
                            <option value="{{ $ans }}" {{ $question->correct_answer == $ans ? 'selected' : '' }}>{{ $ans }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Update Soal</button>
            </form>
        </div>
    </div>
</div>
@endsection
