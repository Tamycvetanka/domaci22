<!DOCTYPE html>
<html>
<head>
    <title>Homepage</title>
</head>
<body>

<h1>Welcome</h1>

<p>Sat: {{ $sat }}</p>
<p>Vreme: {{ $trenutnoVreme }}</p>

<a href="{{ route('products.all') }}">Svi proizvodi</a>
<br>
<a href="{{ route('products.create') }}">Dodaj proizvod</a>

<hr>

<h2>Poslednjih 6 proizvoda</h2>

@foreach($products as $product)

    <div style="border:1px solid black; padding:10px; margin:10px; width:250px;">
        <p>ID: {{ $product->id }}</p>
        <p>Naziv: {{ $product->title }}</p>
        <p>Cena: {{ $product->price }}</p>

        <a href="{{ route('products.single',$product->id) }}">View</a>
    </div>

@endforeach

</body>
</html>
