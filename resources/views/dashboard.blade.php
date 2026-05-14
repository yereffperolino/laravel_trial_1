@extends('layouts.app')

@section('content')
<h2>Dashboard</h2>
<p>You're logged in!</p>
<a href="{{ route('products.index') }}">Go to Products</a>
@endsection
