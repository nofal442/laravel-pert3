<!DOCTYPE html>
<html>
<head>
    <title>Library Data</title>
</head>
<body>
    <h1>Genres</h1>
    <ul>
        @foreach($genres as $genre)
            <li>{{ $genre['id'] }} - {{ $genre['name'] }}</li>
        @endforeach
    </ul>

    <h1>Authors</h1>
    <ul>
        @foreach($authors as $author)
            <li>{{ $author['id'] }} - {{ $author['name'] }}</li>
        @endforeach
    </ul>
</body>
</html>