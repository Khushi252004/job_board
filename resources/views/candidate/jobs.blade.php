@if($jobs->isEmpty())
    <p>No jobs available</p>
@else
    @foreach($jobs as $job)
        <div>
            <h3>{{ $job->title }}</h3>
            <p>{{ $job->description }}</p>
        </div>
    @endforeach
@endif
