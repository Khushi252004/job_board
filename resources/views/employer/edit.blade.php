@extends('nav')
@section('content')
<div class="container">
    <h2>Edit Job</h2>

    <form action="{{ route('employer.update', $job->id) }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Job Title</label>
            <input type="text" name="title" class="form-control" value="{{ $job->title }}" required>
        </div>
        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" required>{{ $job->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" class="form-control" value="{{ $job->location }}" required>
        </div>
        <div class="mb-3">
            <label>Salary(optional)</label>
            <input type="number" name="salary" class="form-control" value="{{ $job->salary }}">
        </div>
        <div class="mb-3">
            <label>Skills</label>
            <input type="text" name="skills_required" class="form-control" value="{{ $job->skills_required }}">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" id="status" class="form-control" required>
                <option value="">-- Select Status --</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" {{ old('status', $job->status) == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Update Job</button>
    </form>
</div>
@endsection