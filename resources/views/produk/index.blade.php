<!DOCTYPE html>
<html>
<head>
    <title>Daftar Produk</title>
</head>
<body>

<h1>Daftar Produk</h1>

@if(isset($produk) && count($produk) > 0)
    <ul>
        @foreach($produk as $item)
            <li>{{ $item->nama }} - Rp {{ number_format($item->harga) }}</li>
        @endforeach
    </ul>
@else
    <p>Belum ada produk.</p>
@endif

</body>
</html>
