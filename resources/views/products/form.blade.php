<div class="mb-3">
    <label class="form-label" for="name">Product Name</label>
    <input class="form-control" id="name" name="name" value="{{ old('name', $product?->name) }}" maxlength="255" required>
</div>
<div class="mb-3">
    <label class="form-label" for="description">Description</label>
    <textarea class="form-control" id="description" name="description" rows="3" maxlength="10000" required>{{ old('description', $product?->description) }}</textarea>
</div>
<div class="row">
    <div class="col-sm-6 mb-3">
        <label class="form-label" for="price">Price (Rp)</label>
        <input class="form-control" id="price" name="price" type="number" value="{{ old('price', $product?->price) }}" min="1" max="1000000000" step="1" required>
    </div>
    <div class="col-sm-6 mb-3">
        <label class="form-label" for="stock">Stock</label>
        <input class="form-control" id="stock" name="stock" type="number" value="{{ old('stock', $product?->stock) }}" min="0" max="1000000" step="1" aria-describedby="stock-help" required>
        <small class="text-muted" id="stock-help">Available units, excluding items already reserved in carts.</small>
    </div>
</div>
<div class="mb-3">
    <label class="form-label" for="category_id">Category</label>
    <select class="form-select" id="category_id" name="category_id" required>
        <option value="">Select category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $product?->category_id) === $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
</div>
<div class="mb-3">
    <label class="form-label" for="image">{{ $product ? 'Replacement Image (optional)' : 'Image' }}</label>
    @if ($product)
        <img class="current-image d-block mb-2" src="{{ $product->image_url }}" alt="Current image of {{ $product->name }}" width="80" height="80">
    @endif
    <input class="form-control" id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" @required(! $product) aria-describedby="image-help">
    <small class="text-muted" id="image-help">JPG, PNG or WebP, up to 4 MB. {{ $product ? 'Leave empty to keep the current image.' : '' }}</small>
</div>
