@extends('backend.admin.master')

@section('content')
<div class="page-content">

    @include('backend.section.breadcrumb', ['title'=> 'Fukushuu', 'sub_title'=> 'Edit Fukushuu'])

    <div class="card col-md-8">
        <div class="card-body p-4">

            <div style="display: flex; align-items:center; justify-content:space-between">
                <h5 class="mb-4">Edit Fukushuu</h5>
                <a href="{{ route('admin.fukushuu.index') }}" class="btn btn-primary">Back</a>
            </div>

            <form class="row g-3" method="post" action="{{ route('admin.fukushuu.update', $fukushuu->id) }}">
                @csrf
                @method('PUT')

                <div class="col-md-6">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" value="{{ $fukushuu->name }}">
                </div>

                <div class="col-md-6">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text" class="form-control" name="slug" value="{{ $fukushuu->slug }}">
                </div>

                <div class="col-md-12">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" name="description">{{ $fukushuu->description }}</textarea>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Select Instructors</label>
                    <select name="instructors[]" class="form-control" multiple>
                        @foreach($instructors as $instructor)
                            <option value="{{ $instructor->id }}" {{ in_array($instructor->id, $selectedInstructors) ? 'selected' : '' }}>
                                {{ $instructor->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-12">
                    <label class="form-label">Select Students</label>
                    <select name="students[]" class="form-control" multiple>
                        @foreach($students as $student)
                            <option value="{{ $student->id }}" {{ in_array($student->id, $selectedStudents) ? 'selected' : '' }}>
                                {{ $student->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-12">
                    <button type="submit" class="btn btn-success px-4">Update</button>
                </div>
            </form>

        </div>
    </div>
</div>
@endsection
