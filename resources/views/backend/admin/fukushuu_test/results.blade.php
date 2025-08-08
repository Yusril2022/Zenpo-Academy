@extends('backend.admin.master')

@section('content')

<style>
    .card-header {
        background-color: #f1f3f5;
        font-size: 1.1rem;
        padding: 15px;
    }

    .card-body {
        font-size: 0.9rem;
        padding: 20px;
    }

    .progress-bar {
        height: 12px;
    }

    .list-group-item {
        font-size: 0.85rem;
    }

    .badge {
        font-size: 1rem;
    }

    .text-success {
        color: #28a745 !important;
    }

    .text-danger {
        color: #dc3545 !important;
    }

    .badge.bg-success {
        background-color: #28a745;
    }

    .badge.bg-danger {
        background-color: #dc3545;
    }
</style>


<div class="container-fluid">
    <!-- Test Overview Header -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h4 class="fw-bold mb-1">Hasil Test: {{ $test->title }}</h4>
            <p><strong>Fukushuu:</strong> {{ $test->fukushuu->name }}</p>
            <hr>

            <!-- User's Score Overview -->
            @forelse($groupedAnswers as $userId => $answers)
                @php
                    $user = $answers->first()->user;
                    $totalQuestions = $answers->count();
                    $correctAnswers = $answers->where('is_correct', true)->count();
                    $score = round(($correctAnswers / max($totalQuestions, 1)) * 100);
                @endphp

                <!-- User Score Card -->
                <div class="card mb-3 shadow-sm border-light">
                    <div class="card-header d-flex justify-content-between align-items-center bg-primary ">
                        <strong style="color: white;">{{ $user->name }}</strong>
                        <span class="badge bg-{{ $score >= 60 ? 'success' : 'danger' }} text-white">{{ $score }}%</span>
                    </div>
                    <div class="card-body">
                        <p>Total Pertanyaan: {{ $totalQuestions }}</p>
                        <p>Jawaban Benar: {{ $correctAnswers }}</p>
                        
                        <!-- Progress Bar for Test Completion -->
                        <div class="progress mb-3">
                            <div class="progress-bar" role="progressbar" style="width: {{ $score }}%;" aria-valuenow="{{ $score }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        
                        <h6>Detail Jawaban:</h6>
                        <ul class="list-group list-group-flush">
                            @foreach($answers as $answer)
                           
                                <li class="list-group-item">
                                    <div>
                                        <strong>{{ $answer->question->question }}</strong><br>
                                        Jawaban: <code>{{ $answer->answer }}</code> <br>
                                        <span class="{{ $answer->is_correct ? 'text-success' : 'text-danger' }}">
                                            {!! $answer->is_correct ? '✅ Benar' : '❌ Salah' !!}
                                        </span>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @empty
                <p class="text-muted">Belum ada yang mengerjakan test ini.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
