@extends('layouts.app')

@section('content')
<h2>Add New Product</h2>

<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <input type="text" name="name" placeholder="Product Name"> <br>
    <input type="number" name="qty" placeholder="Quantity"> <br>
    <input type="text" name="price" placeholder="Price"> <br>
    <button type="submit">Save</button>
    <a href="{{ route('products.index') }}">Cancel</a>
</form>
@endsection
