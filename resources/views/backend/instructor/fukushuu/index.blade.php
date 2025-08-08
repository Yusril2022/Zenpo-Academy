@extends('backend.instructor.master')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="card-title mb-4">Fukushuu yang Anda Ampu</h5>
                <div class="row">
                    @forelse($fukushuus as $fukushuu)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="border rounded p-3 h-100 bg-light">
                                <h6 class="fw-bold text-primary mb-3">{{ $fukushuu->name }}</h6>
                                <a href="{{ route('instructor.fukushuu.show', $fukushuu->id) }}" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="bx bx-show"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-info text-center" role="alert">
                                <i class="bx bx-info-circle me-1"></i> Belum ada Fukushuu yang Anda ampu.
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
