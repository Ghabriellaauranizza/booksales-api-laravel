<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Genres</title>
</head>
<body>
    <h1>GENRES</h1>
    <p>Ini adalah daftar genres</p>

    <!-- Perulangan untuk menampilkan setiap buku dari variabel $books yang dikirim dari controller -->
     @foreach ($genres as $genre)
        <ul>
            <li>{{ $genre['name']}}</li>
            <li>{{ $genre['description'] }}</li>
        </ul>
     @endforeach

    <h1>AUTHOR</h1>
    <p>Ini adalah daftar author</p>
    @foreach ($authors as $author)
    <ul>
        <li>{{ $author['name'] }}</li>
    </ul>
    
    @endforeach
</body>
</html>