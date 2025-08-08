@extends('backend.admin.master')

@section('content')
<div class="page-content">

    @include('backend.section.breadcrumb', ['title'=> 'Instructor', 'sub_title'=> 'Add Instructor'])

    <div class="card col-md-8">
        <div class="card-body p-4">

            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="mb-0">Add Instructor</h5>
                <a href="{{ route('admin.instructor.index') }}" class="btn btn-primary">Back</a>
            </div>

            @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form class="row g-3" method="POST" action="{{ route('admin.instructor.store') }}">
                @csrf

                <div class="col-md-6">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" name="first_name" id="first_name" required>
                </div>

                <div class="col-md-6">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" name="last_name" id="last_name" required>
                </div>

                <div class="col-md-12">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" class="form-control" name="name" id="name" required>
                </div>

                <div class="col-md-12">
                    <label for="noreg" class="form-label">No Registrasi</label>
                    <input type="text" class="form-control" name="noreg" id="noreg" required>
                </div>

                <div class="col-md-12">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" id="email" required>
                </div>

                <div class="col-md-12">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" required>
                </div>

                {{-- Auto role: instructor --}}
                <input type="hidden" name="role" value="instructor">

                <div class="col-md-12">
                    <button type="submit" class="btn btn-primary px-4 w-100">Submit</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('customjs/admin/instructor.js') }}"></script>
@endpush