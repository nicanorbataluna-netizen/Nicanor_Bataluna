@extends('layouts.app')
@section('content')
<a href="{{ route('products.index') }}" class="btn btn-link px-0">← Back</a>
<img src="{{ asset('storage/' . $product->image) }}" class="w-100 rounded mb-3"
     style="max-height:300px;object-fit:cover" alt="{{ $product->name }}">
<h3>{{ $product->name }}</h3>
<div class="text-success fs-4">${{ number_format($product->price, 2) }}</div>
<p class="text-muted">{{ $product->description }}</p>

<form method="POST" action="{{ route('cart.add', $product) }}" class="d-flex gap-2 mb-3">
    @csrf
    <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}"
           class="form-control" style="max-width:90px">
    <button class="btn btn-success flex-grow-1" @disabled($product->stock < 1)>Add to cart</button>
</form>

<a href="{{ route('products.edit', $product) }}" class="btn btn-outline-secondary btn-sm">Edit</a>
<form method="POST" action="{{ route('products.destroy', $product) }}" class="d-inline"
      onsubmit="return confirm('Delete this product?')">
    @csrf
    @method('DELETE')
    <button class="btn btn-outline-danger btn-sm">Delete</button>
</form>
@endsection