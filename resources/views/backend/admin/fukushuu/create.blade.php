@extends('backend.admin.master')

@section('content')
<div class="page-content">

    @include('backend.section.breadcrumb', ['title'=> 'Fukushuu', 'sub_title'=> 'Insert-Fukushuu']);

    <div class="card col-md-8">
        <div class="card-body p-4">

            <div style="display: flex; align-items:center; justify-content:space-between">
                <h5 class="mb-4">Add Fukushuu</h5>
                <a href="{{ route('admin.fukushuu.index') }}" class="btn btn-primary">Back</a>
            </div>

            <form class="row g-3" method="post" action="{{ route('admin.fukushuu.store') }}">
    @csrf

    <!-- Name -->
    <div class="col-md-6">
        <label for="name" class="form-label">Fukushuu Name</label>
        <input type="text" class="form-control" name="name" id="name" placeholder="Enter the Fukushuu name">
    </div>

    <!-- Slug -->
    <div class="col-md-6">
        <label for="slug" class="form-label">Slug</label>
        <input type="text" class="form-control" name="slug" id="slug" placeholder="Auto or custom slug">
    </div>

    <!-- Description -->
    <div class="col-md-12">
        <label for="description" class="form-label">Description (optional)</label>
        <textarea class="form-control" name="description" id="description" rows="3"></textarea>
    </div>

    <!-- Select Students -->
    <div class="col-md-6">
        <label for="students" class="form-label">Assign Students</label>
        <select class="form-control" name="students[]" id="students" multiple>
            @foreach($students as $student)
                <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->email }})</option>
            @endforeach
        </select>
    </div>

    <!-- Select Instructors -->
    <div class="col-md-6">
        <label for="instructors" class="form-label">Assign Instructors</label>
        <select class="form-control" name="instructors[]" id="instructors" multiple>
            @foreach($instructors as $instructor)
                <option value="{{ $instructor->id }}">{{ $instructor->name }} ({{ $instructor->email }})</option>
            @endforeach
        </select>
    </div>

    <div class="col-md-12">
        <button type="submit" class="btn btn-primary w-100">Submit</button>
    </div>
</form>


        </div>
    </div>
</div>  
@endsection

@push('scripts')
<script src="{{ asset('customjs/admin/fukushuu.js') }}"></script>
@endpush