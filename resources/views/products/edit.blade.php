@extends('layouts.app')

@section('content')
<h2>Edit Product</h2>

<form action="{{ route('products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $product->name }}"> <br>
    <input type="number" name="qty" value="{{ $product->qty }}"> <br>
    <input type="text" name="price" value="{{ $product->price }}"> <br>
    <button type="submit">Update</button>
    <a href="{{ route('products.index') }}">Cancel</a>
</form>
@endsection
