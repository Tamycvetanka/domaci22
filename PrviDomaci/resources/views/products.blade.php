<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
</head>
<body>

<h1>Svi proizvodi</h1>

<a href="{{ route('home') }}">Home</a>
<br>
<a href="{{ route('products.create') }}">Dodaj proizvod</a>

<hr>

@foreach($products as $product)

    <div style="border:1px solid black; padding:10px; margin:10px; width:250px;">
        <p>ID: {{ $product->id }}</p>
        <p>Naziv: {{ $product->title }}</p>
        <p>Cena: {{ $product->price }}</p>

        <a href="{{ route('products.single',$product->id) }}">View</a>

        <br>

        <a href="{{ route('products.delete',$product->id) }}">Delete</a>
    </div>

@endforeach

</body>
</html>
