@extends('backend.admin.master')

@section('content')
<div class="page-content">
    @include('backend.section.breadcrumb', ['title'=> 'Fukushuu Detail', 'sub_title'=> $fukushuu->name])

    <div class="card">
        <div class="card-body">

            <h4>{{ $fukushuu->name }}</h4>
            <p><strong>Slug:</strong> {{ $fukushuu->slug }}</p>
            <p><strong>Description:</strong> {{ $fukushuu->description ?? '-' }}</p>

            <hr>

            <h5 class="mt-4">👨‍🏫 Instructors</h5>
@if($fukushuu->instructors->isNotEmpty())
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @foreach($fukushuu->instructors as $instructor)
        <tr>
            <td>{{ $instructor->name }}</td>
            <td>{{ $instructor->email }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p class="text-muted">Belum ada instructor.</p>
@endif


            <h5 class="mt-4">👩‍🎓 Students</h5>
@if($fukushuu->students->isNotEmpty())
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        @foreach($fukushuu->students as $student)
        <tr>
            <td>{{ $student->name }}</td>
            <td>{{ $student->email }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p class="text-muted">Belum ada student.</p>
@endif


            <hr>
            <h4>🧑‍💻 Meet Schedule</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Judul Meet</th>
                        <th>Waktu</th>
                        <th>Link Meet</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fukushuu->meets as $meet)
                    <tr>
                        <td>{{ $meet->title }}</td>
                        <td>{{ \Carbon\Carbon::parse($meet->scheduled_at)->format('d M Y H:i') }}</td>
                        <td><a href="{{ $meet->meet_link }}" target="_blank">Join</a></td>
                        <td>
                            <a href="{{ route('admin.fukushuu.meet.edit', [$fukushuu->id, $meet->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.fukushuu.meet.destroy', [$fukushuu->id, $meet->id]) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada jadwal meet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <a href="{{ route('admin.fukushuu.meet.create', $fukushuu->id) }}" class="btn btn-primary">+ Tambah Meet</a>


            <hr>
            <h4>📁 Daftar Materi</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>File</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fukushuu->materials as $material)
                    <tr>
                        <td>{{ $material->title }}</td>
                        <td>{{ $material->description }}</td>
                        <td>
                            <a href="{{ asset('storage/' . $material->file_path) }}" target="_blank">Download</a>
                        </td>
                        <td>
                            <a href="{{ route('admin.fukushuu.material.edit', [$fukushuu->id, $material->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('admin.fukushuu.material.destroy', [$fukushuu->id, $material->id]) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center">Belum ada materi.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
            <a href="{{ route('admin.fukushuu.material.create', $fukushuu->id) }}" class="btn btn-primary">+ Tambah Materi</a>


            <hr>

            <div class="mt-4">
                <div class="d-flex justify-content-between align-items-center">
                    <h5>📝 Test / Kuis</h5>



                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Nama Test</th>
                            <th>Deskripsi</th>
                            <th>Jumlah Soal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($fukushuu->tests as $test)
                        <tr>
                            <td>{{ $test->title }}</td>
                            <td>{{ $test->description }}</td>
                            <td>{{ $test->questions->count() }}</td>
                            <td>
                                <a href="{{ route('admin.fukushuu.test.show', $test->id) }}" class="btn btn-sm btn-info">Detail</a>
                                <a href="{{ route('admin.fukushuu.test.results', $test->id) }}" class="btn btn-sm btn-primary">Lihat Hasil</a>
                                <a href="{{ route('admin.fukushuu.test.edit', $test->id) }}" class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('admin.fukushuu.test.destroy', $test->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <a href="{{ route('admin.fukushuu.test.create', $fukushuu->id) }}" class="btn btn-primary">
                    + Tambah Test
                </a>

            </div>




        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Alert Hapus MEET
    document.querySelectorAll('.delete-meet').forEach(button => {
        button.addEventListener('click', function() {
            const meetId = this.dataset.id;
            const meetTitle = this.dataset.title;

            Swal.fire({
                title: 'Yakin hapus jadwal meet?',
                text: `Meet "${meetTitle}" akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-meet-form-${meetId}`).submit();
                }
            });
        });
    });

    // Alert Hapus TEST
    document.querySelectorAll('.delete-test').forEach(button => {
        button.addEventListener('click', function() {
            const testId = this.dataset.id;
            const testName = this.dataset.name;

            Swal.fire({
                title: 'Yakin hapus test?',
                text: `Test "${testName}" akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-test-form-${testId}`).submit();
                }
            });
        });
    });

    // Alert Hapus MATERI
    document.querySelectorAll('.delete-material').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.dataset.id;
            const title = this.dataset.title;

            Swal.fire({
                title: 'Yakin hapus materi?',
                text: `Materi "${title}" akan dihapus permanen!`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`delete-material-form-${id}`).submit();
                }
            });
        });
    });
</script>
@endpush



@endsection