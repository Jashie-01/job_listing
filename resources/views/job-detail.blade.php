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

    <h1>{{ $job['title'] }}</h1>
    <p><b>Salary:</b> {{ $job['salary'] }}</p>
    <p><b>Description:</b> {{ $job['description'] }}</p><br>

    <a href="/Jobs">Back to job list</a>

</body>
</html>