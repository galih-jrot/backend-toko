<html>
    <head>
        <title>home</title>
    </head>
    <body>
        <ul>
        <h1>Welcome to the home page</h1>
        @foreach ($produk as $data)
        <h2>{{ $data->nama_produk }}</h2>
        <p>price: {{ $data->harga }}</p>
        <p>category: {{ $data->kategori->nama_kategori }}</p>
        @endforeach
    </body>
</html>