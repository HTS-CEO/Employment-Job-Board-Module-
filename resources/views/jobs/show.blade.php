@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $job->name }}</h1>
    <p>{{ $job->description }}</p>
    <p><strong>Location:</strong> {{ $job->location }}</p>
    <a href="{{ route('applications.apply', $job->id) }}" class="btn btn-primary">Apply for this Job</a>
    <a href="{{ route('jobs.listings') }}" class="btn btn-secondary">Back to Listings</a>
</div>
@endsection