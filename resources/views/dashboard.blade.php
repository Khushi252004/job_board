{{-- @extends('layouts.app') --}}
@extends('nav')
@section('content')
<div class="container">
 
    <h2 class="mb-4">
        Welcome, {{ $user->name }}!
        <small class="text-muted">({{ ucfirst($role) }})</small>
    </h2>

    {{-- EMPLOYER DASHBOARD --}}
    @if($role === 'employer')
        <div class="mb-4">
            <a href="{{ route('employer.create_job') }}" class="btn btn-primary">+ Create New Job</a>
        </div>

        <h4>Your Posted Jobs</h4>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Status</th>
                    <th>Applicants</th>
                    <th>Posted On</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jobs as $job)
                    @if($job->status != 'Removed')

                    <tr>
                        <td> <a href="{{ route('employer.show', $job->id) }}" class="text-decoration-none text-primary">{{ $job->title }}</td>
                        <td>{{ ucfirst($job->status) }}</td>
                        <td>{{ $job->applications->count() }}</td>
                        <td>{{ $job->created_at->format('d M Y') }}</td>
                        <td>
                           <a href="{{ route('employer.edit', $job->id) }}" class="btn btn-warning btn-sm">Edit</a>
                            
                           <form action="{{ route('employer.destroy', $job->id) }}" method="POST" class="d-inline">
                           @csrf
                           @method('DELETE')
                           <button type="submit" class="btn btn-danger btn-sm"
                            onclick="return confirm('Are you sure you want to delete this job?')">
                            Delete
                           </button>
                           </form>
                        </td>
                    </tr>
                   @endif
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No jobs posted yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    {{-- CANDIDATE DASHBOARD --}}
    @if($role === 'candidate')
       
    <div class="container mt-4">
   
    {{-- Flash messages --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Applied Jobs -->
    <h4>Jobs You Applied For</h4>
    <table class="table table-bordered mt-2">
        <thead class="table-light">
            <tr>
                <th>Job Title</th>
                <th>Employer</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($appliedJobs as $app)
                <tr>
                    {{-- <td>{{ $app->job->title }}</td> --}}
                    <td>{{ $app->job->title ?? 'Job Deleted or Unavailable' }}</td>
                    <td>{{ $app->job->employer->name ?? 'N/A' }}</td>
                    {{-- <td>{{ ucfirst($app->status?? 'N/A')}}</td> --}}
                    @if($app->job)
                @php
                    if ($app->job->status === 'Removed') {
                        $displayStatus = 'Removed';
                    } elseif ($app->job->status === 'Close') {
                        $displayStatus = 'Closed';
                    } else {
                        $displayStatus = ucfirst($app->status ?? 'Applied');
                    }
                @endphp
                <td>{{ $displayStatus }}</td>
            @else
                <td>N/A</td>
            @endif
                    </tr>
                   @empty
                   <tr>
                    <td colspan="3" class="text-center text-muted">You haven’t applied for any jobs yet.</td>
                   </tr>
            @endforelse
        </tbody>
    </table>

    <hr>

    <!-- Recommended Jobs -->
    <h4>Recommended Jobs (Based on Your Skills)</h4>
    <table class="table table-bordered mt-2">
        <thead class="table-light">
            <tr>
                <th>Job Title</th>
                <th>Employer</th>
                <th>Description</th>
                <th>Required Skills</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($matchingJobs as $job)
               @php
              @endphp
              
                <tr>
                    <td>{{ $job->title }}</td>
                    <td>{{ $job->employer->name ?? 'N/A' }}</td>
                    <td>{{ $job->description }}</td>
                    <td>{{ $job->skills_required }}</td>
                    <td>
                        <!-- Apply Button triggers modal -->
                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#applyModal{{ $job->id }}">
                            Apply
                        </button>

                        <!-- Apply Modal -->
                        <div class="modal fade" id="applyModal{{ $job->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('candidate.apply', $job->id) }}">
                                    @csrf
                                     <input type="hidden" name="job_id" value="{{ $job->id }}">
                                     <input type="hidden" name="applied_job_id" value="{{ $job->id }}">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Apply for {{ $job->title }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="cover_letter" class="form-label">Cover Letter (optional)</label>
                                                <textarea name="cover_letter" class="form-control" rows="4" placeholder="Write a short message..."></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-success">Submit Application</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
 
            @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">No matching jobs found yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
</div>
 @endif

</div>

@endsection