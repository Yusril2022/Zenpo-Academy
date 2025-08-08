@extends('backend.admin.master')

@section('content')
<div class="page-content">
    @include('backend.section.breadcrumb', ['title'=> 'Edit Materi', 'sub_title'=> $material->title])

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.fukushuu.material.update', $material->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Judul Materi</label>
                    <input type="text" name="title" class="form-control" value="{{ $material->title }}" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control">{{ $material->description }}</textarea>
                </div>

                <div class="mb-3">
                    <label>Ganti File (opsional)</label>
                    <input type="file" name="file" class="form-control">
                    <small class="text-muted">Biarkan kosong jika tidak ingin mengganti file.</small>
                </div>

                <button type="submit" class="btn btn-primary">Update Materi</button>
                <a href="{{ route('admin.fukushuu.show', $material->fukushuu_id) }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
</div>
@endsection
