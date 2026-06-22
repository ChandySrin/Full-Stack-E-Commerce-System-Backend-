@csrf
<label>Category
    <select name="category_id">
        <option value="">No category</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id ?? '') === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
</label>
<label>Name
    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required>
</label>
<label>Description
    <textarea name="description">{{ old('description', $product->description ?? '') }}</textarea>
</label>
<label>Price
    <input type="number" name="price" value="{{ old('price', $product->price ?? '0.00') }}" min="0" step="0.01" required>
</label>
<label>Stock
    <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" step="1" required>
</label>
<label>Image URL
    <input type="url" name="image_url" value="{{ old('image_url', $product->image_url ?? '') }}">
</label>
<label class="check">
    <input type="checkbox" name="status" value="1" @checked(old('status', $product->status ?? true))>
    Active
</label>
<div class="actions">
    <button class="btn primary" type="submit">Save Product</button>
    <a class="btn secondary" href="{{ route('admin.products.index') }}">Cancel</a>
</div>
