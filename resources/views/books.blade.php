<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Dattang</title>
</head>
<body>
    <h1>HELLOW WORD</h1>
    <p>SELAMAT DATANG DITOKO BOOKSALES</p>

    <!-- Perulangan untuk menampilkan setiap buku dari variabel $books yang dikirim dari controller -->
    @foreach ( $books as $book )
        <ul>
            <li>{{$book['name']}}</li>
            <li>{{$book['description']}}</li>
            <li>{{$book['price']}}</li>
            <li>{{$book['stock']}}</li>
        </ul>
    
    @endforeach
    
</body>
</html>