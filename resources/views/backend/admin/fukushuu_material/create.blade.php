@extends('backend.admin.master')

@section('content')
<div class="page-content">
    @include('backend.section.breadcrumb', ['title'=> 'Upload Materi', 'sub_title'=> $fukushuu->name])

    <div class="card col-md-8">
        <div class="card-body p-4">

            <h5 class="mb-4">Upload Materi Belajar ke: {{ $fukushuu->name }}</h5>

            <form method="POST" action="{{ route('admin.fukushuu.material.store', $fukushuu->id) }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label>Judul Materi</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label>File Materi</label>
                    <input type="file" name="file" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary">Upload</button>
                <a href="{{ route('admin.fukushuu.show', $fukushuu->id) }}" class="btn btn-secondary">Back</a>
            </form>

        </div>
    </div>
</div>
@endsection
