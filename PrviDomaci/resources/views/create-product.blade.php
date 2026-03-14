<!DOCTYPE html>
<html>
<head>
    <title>Create Product</title>
</head>
<body>

<h1>Dodaj proizvod</h1>

<a href="{{ route('products.all') }}">Nazad</a>

<hr>

<form action="{{ route('products.store') }}" method="POST">

    @csrf

    <label>Naziv</label>
    <br>
    <input type="text" name="title">

    <br><br>

    <label>Cena</label>
    <br>
    <input type="text" name="price">

    <br><br>

    <button type="submit">Save</button>

</form>

</body>
</html>
