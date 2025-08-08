@extends('backend.admin.master')

@section('content')
<div class="page-content">
    @include('backend.section.breadcrumb', ['title'=> 'Edit Meet', 'sub_title'=> $meet->title])

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.fukushuu.meet.update', $meet->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Judul Meet</label>
                    <input type="text" name="title" class="form-control" value="{{ $meet->title }}" required>
                </div>

                <div class="mb-3">
                    <label>Link Meet</label>
                    <input type="url" name="meeting_link" class="form-control" value="{{ $meet->meeting_link }}" required>
                </div>

                <div class="mb-3">
                    <label>Jadwal</label>
                    <input type="datetime-local" name="scheduled_at" class="form-control"
                        value="{{ \Carbon\Carbon::parse($meet->scheduled_at)->format('Y-m-d\TH:i') }}" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control">{{ $meet->description }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update Meet</button>
                <a href="{{ route('admin.fukushuu.show', $meet->fukushuu_id) }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
