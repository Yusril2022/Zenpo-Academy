@extends('backend.user.master')

@section('content')
<div class="page-content">
   

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom fw-bold fs-5">
            🎓 Fukushuu yang Kamu Ikuti
        </div>
        <div class="card-body">
            @forelse($fukushuus as $fukushuu)
                <div class="card mb-3 border-0 shadow-sm">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1">{{ $fukushuu->name }}</h5>
                            <p class="mb-2 text-muted"><strong>Deskripsi:</strong> {{ $fukushuu->description }}</p>
                            <div class="d-flex gap-3 small text-secondary">
                                <span>📚 Materi: <strong>{{ $fukushuu->materials->count() }}</strong></span>
                                <span>🧑‍💻 Meet: <strong>{{ $fukushuu->meets->count() }}</strong></span>
                                <span>📝 Test: <strong>{{ $fukushuu->tests->count() }}</strong></span>
                            </div>
                        </div>
                        <div>
                            <a href="{{ route('user.fukushuu.show', $fukushuu->slug) }}" class="btn btn-primary">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted">Kamu belum mengikuti Fukushuu manapun.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection
