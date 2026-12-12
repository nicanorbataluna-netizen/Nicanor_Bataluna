@extends('layouts.app')
@section('content')
<form class="row g-2 mb-3">
    <div class="col-12">
        <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search products">
    </div>
    <div class="col-8">
        <select name="category" class="form-select">
            <option value="">All categories</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('category') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-4"><button class="btn btn-success w-100">Filter</button></div>
</form>

<div class="row row-cols-2 g-3">
    @forelse ($products as $product)
        <div class="col"><x-product-card :product="$product" /></div>
    @empty
        <p class="text-muted">No products found.</p>
    @endforelse
</div>

<div class="mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>
@endsection