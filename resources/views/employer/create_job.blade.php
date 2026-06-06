@extends('nav')
@section('content')
<div class="container mt-5">
    <h2 class="mb-4">Post a New Job</h2>

    <form method="POST" action="{{ route('employer.store') }}">
        @csrf
        <div class="mb-3">
            <label>Job Title</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="4" required></textarea>
        </div>

        <div class="mb-3">
            <label>Location</label>
            <input type="text" name="location" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Salary (optional)</label>
            <input type="text" name="salary" class="form-control">
        </div>

        <div class="mb-3">
            <label>Skills</label>
            <input type="text" name="skills_required" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Submit Job</button>
    </form>
</div>
@endsection
