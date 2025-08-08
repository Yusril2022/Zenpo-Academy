@extends('backend.admin.master')

@section('content')
<div class="page-content">
    <h5>Create Meet for: {{ $fukushuu->name }}</h5>

    <form action="{{ route('admin.fukushuu.meet.store', $fukushuu->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Zoom/Meet Link</label>
            <input type="url" name="meeting_link" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Schedule (Date & Time)</label>
            <input type="datetime-local" name="scheduled_at" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Create Meet</button>
        <a href="{{ route('admin.fukushuu.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
