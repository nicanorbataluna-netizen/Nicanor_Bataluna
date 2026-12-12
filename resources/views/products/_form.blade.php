@csrf
<div class="mb-3">
    <label class="form-label">Category</label>
    <select name="category_id" class="form-select">
        @foreach ($categories as $c)
            <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id ?? '') == $c->id)>{{ $c->name }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label">Name</label>
    <input name="name" class="form-control" value="{{ old('name', $product->name ?? '') }}">
</div>
<div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
</div>
<div class="row mb-3">
    <div class="col">
        <label class="form-label">Price</label>
        <input name="price" type="number" step="0.01" class="form-control" value="{{ old('price', $product->price ?? '') }}">
    </div>
    <div class="col">
        <label class="form-label">Stock</label>
        <input name="stock" type="number" class="form-control" value="{{ old('stock', $product->stock ?? '') }}">
    </div>
</div>
<div class="mb-3">
    <label class="form-label">Image (jpg, jpeg, png, webp)</label>
    <input type="file" name="image" class="form-control">
    @if (isset($product) && $product->image)
        <img src="{{ asset('storage/' . $product->image) }}" class="img-thumbnail mt-2" width="120" alt="Current image">
    @endif
</div>
<button class="btn btn-success w-100">Save product</button>