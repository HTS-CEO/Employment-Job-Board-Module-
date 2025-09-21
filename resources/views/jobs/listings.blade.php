@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Job Listings</h1>
    <div class="row">
        @foreach($jobs as $job)
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $job->name }}</h5>
                    <p class="card-text">{{ Str::limit($job->description, 100) }}</p>
                    <p class="card-text"><small class="text-muted">{{ $job->location }}</small></p>
                    <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-primary">Apply Now</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection