@extends('backend.instructor.master')

@section('content')
<div class="container-fluid">
    <!-- Fukushuu Header -->
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <h4 class="fw-bold mb-1">{{ $fukushuu->name }}</h4>
            <p class="text-muted">{{ $fukushuu->description }}</p>
        </div>
    </div>

    <!-- Tab Navigation -->
    <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link active" id="stream-tab" data-bs-toggle="tab" href="#stream" role="tab" aria-controls="stream" aria-selected="true">Stream</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="classwork-tab" data-bs-toggle="tab" href="#classwork" role="tab" aria-controls="classwork" aria-selected="false">Classwork</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="people-tab" data-bs-toggle="tab" href="#people" role="tab" aria-controls="people" aria-selected="false">People</a>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="myTabContent">

        <!-- Stream Tab Content (Empty for Now) -->
        <div class="tab-pane fade show active" id="stream" role="tabpanel" aria-labelledby="stream-tab">
            <!-- Stream Tab Content (Empty for Now) -->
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

        </div>

        <!-- Classwork Tab Content -->
        <div class="tab-pane fade" id="classwork" role="tabpanel" aria-labelledby="classwork-tab">
            <div class="row g-3">
                <!-- Materi -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3"><i class="bi bi-book text-primary me-1"></i> Materi</h6>
                            @forelse($fukushuu->materials as $materi)
                            <div class="mb-2">
                                <div class="fw-semibold">{{ $materi->title }}</div>
                                <a href="{{ asset('storage/' . $materi->file_path) }}" class="btn btn-sm btn-outline-secondary">Lihat Materi</a>
                            </div>
                            @empty
                            <p class="text-muted fst-italic">Belum ada materi.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Test Section -->
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-body">
                            <h6 class="fw-bold mb-3"><i class="bi bi-file-earmark-text text-danger me-1"></i> Test</h6>
                            @foreach($fukushuu->tests as $test)
                            <!-- Tampilkan Title Test -->
                            <div class="mb-3">
                                <h6 class="fw-semibold">{{ $test->title }}</h6> <!-- Menampilkan Title Test -->
                            </div>

                            <!-- Tombol Lihat untuk melihat siapa yang sudah mengerjakan -->
                            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="collapse" data-bs-target="#students-{{ $test->id }}">Lihat</button>

                            <!-- Daftar Siswa yang sudah mengerjakan -->
                            <div id="students-{{ $test->id }}" class="collapse mt-2">
                                <ul class="list-unstyled ms-3">
                                    @foreach($test->answers->groupBy('user_id') as $userId => $answers)
                                    <li><i class="bi bi-person-check-fill text-success me-1"></i>{{ $answers->first()->user->name }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>


            </div>
        </div>

        <!-- People Tab Content -->
        <div class="tab-pane fade" id="people" role="tabpanel" aria-labelledby="people-tab">
            <div class="card shadow-sm border-0 rounded-3">
                <div class="card-body">
                    <!-- <h6 class="fw-bold mb-3"><i class="bi bi-person-fill text-success me-1"></i> People</h6> -->

                    <!-- Instructor(s) Section -->
                    <div class="mb-4">
                        <div class="fw-normal" style="font-size: 25px;">Instructor</div>
                        @forelse($fukushuu->instructors as $instructor)
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{asset('backend/assets/images/default.jpg')}}" alt="Instructor Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                            <div class="ms-3">
                                <div class="fw-normal">{{ $instructor->name }}</div>
                                <small class="text-muted">{{ $instructor->email }}</small>
                            </div>
                        </div>
                        @empty
                        <p class="text-muted fst-italic">Belum ada instruktur.</p>
                        @endforelse
                    </div>

                    <!-- Student(s) Section -->
                    <div>
                        <div class="fw-normal" style="font-size: 25px;">Student</div>
                        @forelse($fukushuu->students as $student)
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{asset('backend/assets/images/default.jpg')}}" alt="Student Photo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">


                            <div class="ms-3">
                                <div class="fw-normal">{{ $student->name }}</div>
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