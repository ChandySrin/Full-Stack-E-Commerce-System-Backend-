@csrf

<div class="form-group">
    <label>Category</label>
    <select name="category_id">
        <option value="">No category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Name</label>
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" placeholder="e.g. Wireless Headphones" required>
</div>

<div class="form-group">
    <label>Description</label>
    <textarea name="description" placeholder="A short product description">{{ old('description', $product->description ?? '') }}</textarea>
</div>

<div class="form-row">
    <div class="form-group">
        <label>Price</label>
        <input type="number" name="price" value="{{ old('price', $product->price ?? '0.00') }}" min="0" step="0.01" required>
    </div>
    <div class="form-group">
        <label>Stock</label>
        <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" step="1" required>
    </div>
</div>

<div class="form-group">
    <label>Image URL</label>
    <input type="url" name="image_url" value="{{ old('image_url', $product->image_url ?? '') }}" placeholder="https://...">
</div>

<label class="check">
    <input type="checkbox" name="status" value="1" @checked(old('status', $product->status ?? true))>
    Active — visible in the catalog
</label>

<div class="form-actions">
    <button class="btn primary" type="submit">
        <i class="bi bi-check-lg"></i>
        Save Product
    </button>
    <a class="btn secondary" href="{{ route('admin.products.index') }}">Cancel</a>
</div>
