@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Application Details</h1>
    <p><strong>Name:</strong> {{ $application->name }}</p>
    <p><strong>Email:</strong> {{ $application->email }}</p>
    <p><strong>Phone:</strong> {{ $application->phone }}</p>
    <p><strong>Photo:</strong> <img src="{{ $application->photo }}" alt="Photo" width="100"></p>
    <p><strong>Availability:</strong> {{ $application->availability }}</p>
    <p><strong>Job:</strong> {{ $application->job->name }}</p>
    <a href="{{ route('applications.print', $application->id) }}" class="btn btn-primary" target="_blank">Print</a>
    <a href="{{ route('application.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection