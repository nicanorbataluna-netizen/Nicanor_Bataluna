@props(['product'])
<a href="{{ route('products.show', $product) }}" class="card h-100 text-decoration-none text-dark">
    <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top"
         style="height:130px;object-fit:cover" alt="{{ $product->name }}">
    <div class="card-body p-2">
        <div class="small text-muted">{{ $product->category->name }}</div>
        <div class="fw-bold">{{ $product->name }}</div>
        <div>${{ number_format($product->price, 2) }}</div>
        <div class="small {{ $product->stock > 0 ? 'text-success' : 'text-danger' }}">
            {{ $product->stock > 0 ? $product->stock . ' in stock' : 'Sold out' }}
        </div>
    </div>
</a>