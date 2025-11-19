<h1>All Job Listings</h1>

@foreach ($jobs as $job)
    <p>{{ $job->title }} - {{ $job->description }}</p>
@endforeach
