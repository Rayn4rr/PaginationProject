<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>pagination Project</title>
</head>

<body>
    <form action="{{ route('products.index') }}" method='GET' name="keyword" id="keyword">
        <label for="Search">Search Product</label>
        <input type="text" name="keyword" placeholder="Cari Produk">
        <button type="submit">cari</button>
        <br>
        <br>
        <input type="checkbox" id="ascending" name="sorting" value="ascending">
        <label for="ascending">Ascending</label>
        <input type="checkbox" id="descending" name="sorting" value="descending">
        <label for="descending">Descending</label>
        <br>
    </form>
    <table>
        <tr>
            <th>name</th>
            <th>price</th>
            <th>stock</th>
        </tr>
        @foreach ($product as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->price }}</td>
                <td>{{ $item->stock }}</td>
            </tr>
        @endforeach
    </table>

    <h1>hello world</h1>
</body>

</html>
