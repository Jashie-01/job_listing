<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <nav>
        <a href="/">Home</a>
        <a href="/About">About</a>
        <a href="/Contact">Contact</a>
        <a href="/Jobs">Jobs</a>
    </nav>

    <h1>This is the job page</h1>
    <h3>Available Jobs</h3>

    <ul>
    @foreach ($jobs as $job)
    <li>
        <a href="/jobs/{{ $job->id }}">
            {{ $job->title }} - {{ $job->salary }}
        </a>
    </li>
    @endforeach
</ul>

</body>
</html>