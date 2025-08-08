@extends('backend.admin.master')

@section('content')
<div class="page-content">
    @include('backend.section.breadcrumb', ['title'=> 'Add Test', 'sub_title'=> $fukushuu->name])

    <div class="card col-md-8">
        <div class="card-body">
            <h5 class="mb-3">Tambah Test / Kuis</h5>

            <form action="{{ route('admin.fukushuu.test.store', $fukushuu->id) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label>Judul Test</label>
                    <input type="text" name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Test</button>
                <a href="{{ route('admin.fukushuu.show', $fukushuu->id) }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
