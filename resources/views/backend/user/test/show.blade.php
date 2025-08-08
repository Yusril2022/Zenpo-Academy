@extends('backend.user.master')

@section('content')
<div class="container py-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-dark">{{ $test->title }}</h2>
        <p class="text-muted fs-5">{{ $test->description }}</p>
    </div>

    <form method="POST" action="{{ route('user.fukushuu.test.submit', $test->id) }}">
        @csrf

        <div class="card border-0 shadow-sm p-4">
            @foreach($questions as $index => $question)
            <div class="mb-4 pb-3 border-bottom">
                <h5 class="fw-semibold mb-3">{{ $index + 1 }}. {{ $question->question }}</h5>
                @foreach(['a', 'b', 'c', 'd'] as $option)
                    <div class="form-check mb-2">
                        <input 
                            class="form-check-input" 
                            type="radio" 
                            name="answers[{{ $question->id }}]" 
                            id="q{{ $question->id }}_{{ $option }}" 
                            value="{{ strtolower($option) }}">
                        <label class="form-check-label" for="q{{ $question->id }}_{{ $option }}">
                            {{ $question->{'option_' . $option} }}
                        </label>
                    </div>
                @endforeach
            </div>
            @endforeach
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-lg btn-primary px-5">
                <i class="bi bi-check-circle me-2"></i>Submit Jawaban
            </button>
        </div>
    </form>
</div>

@endsection