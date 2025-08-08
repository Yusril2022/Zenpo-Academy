@extends('backend.admin.master')

@section('content')
<div class="page-content">
    @include('backend.section.breadcrumb', ['title'=> 'Test Detail', 'sub_title'=> $test->title])

    <div class="card">
        <div class="card-body">

            <h4>{{ $test->title }}</h4>
            <p><strong>Description:</strong> {{ $test->description }}</p>
            <p><strong>Course:</strong> {{ $test->fukushuu->name }}</p>


            <div class="d-flex justify-content-between align-items-center mt-4">
                <h5 class="mb-0">📑 Questions</h5>
            </div>

            @if($test->questions->count())
            <div class="table-responsive mt-3">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 5%;">No</th>
                            <th>Question</th>
                            <th style="width: 25%;">Options</th>
                            <th style="width: 10%;">Correct</th>
                            <th style="width: 20%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($test->questions as $question)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{!! nl2br(e($question->question)) !!}</td>
                            <td>
                                <ul class="mb-0">
                                    <li><strong>A:</strong> {{ $question->option_a }}</li>
                                    <li><strong>B:</strong> {{ $question->option_b }}</li>
                                    <li><strong>C:</strong> {{ $question->option_c }}</li>
                                    <li><strong>D:</strong> {{ $question->option_d }}</li>
                                </ul>
                            </td>
                            <td><span class="badge bg-primary">{{ strtoupper($question->correct_answer) }}</span></td>
                            <td>
                                <a href="{{ route('admin.fukushuu.test.question.edit', [$test->id, $question->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form id="delete-form-{{ $question->id }}" action="{{ route('admin.fukushuu.test.question.destroy', [$test->id, $question->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger delete-question-btn" data-form="delete-form-{{ $question->id }}">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-muted mt-3">Belum ada soal yang ditambahkan.</p>
            @endif

            <a href="{{ route('admin.fukushuu.test.question.create', $test->id) }}" class="btn btn-success">
                + Add Question
            </a>

        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.delete-question-btn');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const formId = this.getAttribute('data-form');

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Soal ini akan dihapus permanen.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(formId).submit();
                    }
                });
            });
        });
    });
</script>
@endpush


@endsection