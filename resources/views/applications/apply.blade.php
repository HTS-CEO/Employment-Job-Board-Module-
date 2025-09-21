@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Apply for {{ $job->name }}</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('applications.store', $job->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" name="phone" class="form-control" required>
        </div>
        <div class="form-group">
            <label for="photo">Photo</label>
            <input type="file" name="photo" class="form-control">
        </div>
        <div class="form-group">
            <label for="availability">Availability</label>
            <textarea name="availability" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Submit Application</button>
    </form>
    <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-secondary">Back to Job</a>
</div>
@endsection