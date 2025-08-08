@extends('backend.user.master')

@section('content')
<div class="page-content container">
    <!-- Title and Fukushuu Description -->
    <div class="text-center mb-5">
        <h2 class="fw-bold text-dark">{{ $fukushuu->name }}</h2>
        <p class="text-secondary fs-5">{{ $fukushuu->description }}</p>
    </div>

    <!-- Tab Navigation -->
    <ul class="nav nav-pills mb-4" id="fukushuuTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="stream-tab" data-bs-toggle="pill" href="#stream" role="tab" aria-controls="stream" aria-selected="true">Meet</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="classwork-tab" data-bs-toggle="pill" href="#classwork" role="tab" aria-controls="classwork" aria-selected="false">Classwork</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="people-tab" data-bs-toggle="pill" href="#people" role="tab" aria-controls="people" aria-selected="false">People</a>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="fukushuuTabsContent">
        <!-- Meet Tab -->
        <div class="tab-pane fade show active" id="stream" role="tabpanel" aria-labelledby="stream-tab">
            <div class="row g-4">
                <!-- Meet Section -->
                <div class="col-md-4">
                    <div class="card border-0 shadow rounded-4 p-3 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-camera-video fs-3 text-info me-2"></i>
                            <h5 class="mb-0 text-dark">Meet</h5>
                        </div>
                        @forelse($fukushuu->meets as $meet)
                            <div class="mb-2">
                                <div class="fw-semibold">{{ $meet->title }}</div>
                                <div class="text-muted small">📅 {{ \Carbon\Carbon::parse($meet->scheduled_at)->format('d M Y H:i') }}</div>
                                @if($meet->meeting_link)
                                    <a href="{{ $meet->meeting_link }}" target="_blank" class="text-success text-decoration-none small">🔗 Join Meet</a>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted fst-italic">Belum ada jadwal meet.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Classwork Tab -->
        <div class="tab-pane fade" id="classwork" role="tabpanel" aria-labelledby="classwork-tab">
            <div class="row g-4">
                <!-- Classwork Section (Materi) -->
                <div class="col-md-6">
                    <div class="card border-0 shadow rounded-4 p-3 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-book fs-3 text-primary me-2"></i>
                            <h5 class="mb-0 text-dark">Classwork</h5>
                        </div>
                        @forelse($fukushuu->materials as $material)
                            <div class="mb-2">
                                <div class="fw-semibold">{{ $material->title }}</div>
                                @if($material->file_path)
                                    <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank" class="text-decoration-none text-primary small">📥 Lihat Materi</a>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted fst-italic">Belum ada materi.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Test Section -->
                <div class="col-md-6">
                    <div class="card border-0 shadow rounded-4 p-3 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-clipboard-check fs-3 text-warning me-2"></i>
                            <h5 class="mb-0 text-dark">Test</h5>
                        </div>
                        @forelse($fukushuu->tests as $test)
                            @php
                                $sudahDikerjakan = \App\Models\UserTestAnswer::where('user_id', auth()->id())
                                    ->where('fukushuu_test_id', $test->id)
                                    ->exists();
                            @endphp
                            <div class="mb-2">
                                <div class="fw-semibold">{{ $test->title }}</div>
                                @if($sudahDikerjakan)
                                    <span class="badge bg-success small">✅ Sudah Dikerjakan</span>
                                @else
                                    <a href="{{ route('user.fukushuu.test.show', $test->id) }}" class="text-warning small text-decoration-none">Kerjakan Sekarang</a>
                                @endif
                            </div>
                        @empty
                            <p class="text-muted fst-italic">Belum ada test.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- People Tab -->
        <div class="tab-pane fade" id="people" role="tabpanel" aria-labelledby="people-tab">
            <div class="row g-4">
                <!-- Instructor(s) Section -->
                <div class="col-md-6">
                    <div class="card border-0 shadow rounded-4 p-3 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-person-fill fs-3 text-success me-2"></i>
                            <h5 class="mb-0 text-dark">Instructor(s)</h5>
                        </div>
                        @forelse($fukushuu->instructors as $instructor)
                            <div class="d-flex align-items-center mb-2">
                                <img src="{{ asset($instructor->photo ? 'storage/' . $instructor->photo : 'backend/assets/images/default.jpg') }}" 
                                     alt="Instructor Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                <div class="ms-3">
                                    <div class="fw-semibold">{{ $instructor->name }}</div>
                                    <small class="text-muted">{{ $instructor->email }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted fst-italic">Belum ada instruktur.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Student(s) Section -->
                <div class="col-md-6">
                    <div class="card border-0 shadow rounded-4 p-3 h-100">
                        <div class="d-flex align-items-center mb-3">
                            <i class="bi bi-person-circle fs-3 text-primary me-2"></i>
                            <h5 class="mb-0 text-dark">Student(s)</h5>
                        </div>
                        @forelse($fukushuu->students as $student)
                            <div class="d-flex align-items-center mb-2">
                                <img src="{{ asset($student->photo ? 'storage/' . $student->photo : 'backend/assets/images/default.jpg') }}" 
                                     alt="Student Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                <div class="ms-3">
                                    <div class="fw-semibold">{{ $student->name }}</div>
                                    <small class="text-muted">{{ $student->email }}</small>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted fst-italic">Belum ada student yang tergabung.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
