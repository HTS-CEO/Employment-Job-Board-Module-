<!DOCTYPE html>
<html>
<head>
    <title>Application Print</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .header { text-align: center; margin-bottom: 20px; }
        .logo { max-width: 200px; }
        .details { margin: 20px 0; }
        .details p { margin: 5px 0; }
    </style>
</head>
<body>
    <div class="header">
        <img src="{{ setting('logo') }}" alt="Logo" class="logo">
        <h1>Job Application</h1>
    </div>
    <div class="details">
        <p><strong>Name:</strong> {{ $application->name }}</p>
        <p><strong>Email:</strong> {{ $application->email }}</p>
        <p><strong>Phone:</strong> {{ $application->phone }}</p>
        <p><strong>Availability:</strong> {{ $application->availability }}</p>
        <p><strong>Job Applied For:</strong> {{ $application->job->name }}</p>
        @if($application->photo)
            <p><strong>Photo:</strong> <img src="{{ $application->photo }}" alt="Photo" width="100"></p>
        @endif
    </div>
</body>
</html>