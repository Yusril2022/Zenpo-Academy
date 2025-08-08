@extends('backend.admin.master')

@section('content')
<div class="page-content">

    @include('backend.section.breadcrumb', ['title'=> 'Fukushuu', 'sub_title'=> 'All-Fukushuu'])

    <div style="display: flex; align-items:center; justify-content:space-between">
        <h6 class="mb-0 text-uppercase">All Fukushuu</h6>
        <a href="{{ route('admin.fukushuu.create') }}" class="btn btn-primary">Add Fukushuu</a>
    </div>

    <hr />
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>NO</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Instructors</th> {{-- PIC --}}
                            <th>Students</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($all_fukushuu as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->description ?? '-' }}</td>

                            <td>
                                @foreach($item->users->where('pivot.role', 'instructor') as $ins)
                                <span class="badge bg-primary">{{ $ins->name }}</span>
                                @endforeach
                            </td>

                            <td>
                                @foreach($item->users->where('pivot.role', 'student') as $stu)
                                <span class="badge bg-success">{{ $stu->name }}</span>
                                @endforeach
                            </td>

                            <td>
                                <a href="{{ route('admin.fukushuu.show', $item->id) }}" class="btn btn-info" style="margin-right: 5px" title="View Detail">
                                    <i class="bi bi-eye-fill"></i>
                                </a>

                                <a href="{{ route('admin.fukushuu.edit', $item->id) }}" class="btn btn-primary" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <a href="javascript:void(0)" class="btn btn-danger delete-fukushuu" data-id="{{ $item->id }}" title="Delete">
                                    <i class="bi bi-trash3-fill"></i>
                                </a>

                                <form id="delete-form-{{ $item->id }}" method="POST" action="{{ route('admin.fukushuu.destroy', $item->id) }}" style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).on('click', '.delete-fukushuu', function(e) {
        e.preventDefault();

        let fukushuuId = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form-' + fukushuuId).submit();
            }
        });
    });
</script>
@endpush