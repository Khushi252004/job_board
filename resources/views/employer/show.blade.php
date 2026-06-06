@extends('nav')

@section('content')
<div class="container mt-4">

    <div class="card shadow p-4">
        <h2 class="mb-3">{{ $job->title }}</h2>
        <p class="text-muted">Posted on {{ $job->created_at->format('d M Y') }}</p>

        <hr>
       
        <h5>Description:</h5>
        <p>{{ $job->description }}</p>

        <h5>Location:</h5>
        <p>{{ $job->location }}</p>

        <h5>Salary:</h5>
        <p>{{ $job->salary ? '₹' . number_format($job->salary, 2) : 'Not specified' }}</p>

        <h5>Skills:</h5>
        <p>{{ $job->skills_required }}</p>

        <h5>Status:</h5>
        <p>{{ $job->status }}</p>

        <h5>Applicants:</h5>
        <p>{{ $job->applications->count() }}</p>

        <h5>Applicants Name:</h5>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Applicants</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
             @if($job->applications->count() > 0)
                    @foreach($job->applications as $application)
                    <tr>
                      <td>
                        <a href="{{ route('employer.viewApplication', $application->id) }}" class="text-primary text-decoration-none">
                        {{ $application->candidate->name ?? 'Unknown' }}
                        </a>
                      
                      </td>
                       @if($application->job)
                      @php
                       // Check if job status is Close
                       $displayStatus = ($application->job->status === 'Close') ? 'Close' : ($application->status ?? 'Applied');
                     @endphp
                       <td>{{ ucfirst($displayStatus) }}</td>
                      {{-- <td>{{ ucfirst($application->status ?? 'Applied') }}</td> --}}
                    @else
                   <td>N/A</td>
                   @endif
                    </tr>
                    @endforeach
             @else
                <span class="text-muted">No applicants yet</span>
             @endif
        </tbody>
        </table>
        <hr>

        <div class="d-flex justify-content-end">
            <a href="{{ route('employer.edit', $job->id) }}" class="btn btn-warning me-2">Edit</a>

            <form action="{{ route('employer.destroy', $job->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger"
                    onclick="return confirm('Are you sure you want to delete this job?')">
                    Delete
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
