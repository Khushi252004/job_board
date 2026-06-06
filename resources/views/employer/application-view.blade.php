@extends('nav')

@section('content')
<div class="container mt-4">
    
    @if(Session::has('success'))
        <div class="alert alert-success">{{ Session::get('success') }}</div>
    @endif
    @if(Session::has('error'))
        <div class="alert alert-danger">{{ Session::get('error') }}</div>
    @endif

    <div class="card shadow-sm p-4">
        <h4 class="mb-3 text-primary">Application Details</h4>

        <h5>Job Title:</h5>
        <p>{{ $application->job->title }}</p>

        <h5>Candidate Information:</h5>
        <ul>
            <li><strong>Name:</strong> {{ $application->candidate->name }}</li>
            <li><strong>Email:</strong> {{ $application->candidate->email }}</li>
            <li><strong>Phone:</strong> {{ $application->candidate->phone ?? 'N/A' }}</li>
            <li><strong>Skills:</strong> {{ $application->candidate->skills ?? 'N/A' }}</li>
        </ul>

        <h5>Cover Letter:</h5>
        <p>{{ $application->cover_letter ?? 'No cover letter provided.' }}</p>
        
        <form action="{{ route('employer.updateStatus', $application->id) }}" method="POST">
           @csrf
        <div class="mb-3">
         <h5>Status</h5>
            <select name="status" id="status" class="form-control" required>
                <option value="">-- Select Status --</option>
                @foreach ($statuses ?? [] as $status)
                    <option value="{{ $status }}" {{ old('status', $application->status) == $status ? 'selected' : '' }}>
                        {{ ucfirst($status) }}
                    </option>
                @endforeach
            </select>
        </div>

          <button type="submit" class="btn btn-primary">Update Status</button>
        </form>

        <a href="{{ route('employer.show', $application->job->id) }}" class="btn btn-secondary mt-3">Back</a>
    </div>
</div>
@endsection