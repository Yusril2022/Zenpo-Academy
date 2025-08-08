@extends('backend.admin.master')

@section('content')
<div class="page-content">
    @include('backend.section.breadcrumb', ['title'=> 'Edit Test', 'sub_title'=> $test->title])

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.fukushuu.test.update', $test->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label>Judul Test</label>
                    <input type="text" name="title" class="form-control" value="{{ $test->title }}" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3">{{ $test->description }}</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Update Test</button>
            </form>
        </div>
    </div>
</div>
@endsection
