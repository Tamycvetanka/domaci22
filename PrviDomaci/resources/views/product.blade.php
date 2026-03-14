<!DOCTYPE html>
<html>
<head>
    <title>Product</title>
</head>
<body>

<h1>Jedan proizvod</h1>

<a href="{{ route('products.all') }}">Nazad</a>

<hr>

@if($product)

    <p>ID: {{ $product->id }}</p>
    <p>Naziv: {{ $product->title }}</p>
    <p>Cena: {{ $product->price }}</p>

@endif

</body>
</html>
