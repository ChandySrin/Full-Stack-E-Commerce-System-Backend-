@csrf

<div class="form-group">
    <label>Name</label>
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" placeholder="e.g. Electronics" required>
</div>

<div class="form-group">
    <label>Description</label>
    <textarea name="description" placeholder="A short description of this category" required>{{ old('description', $category->description ?? '') }}</textarea>
</div>

<label class="check">
    <input type="checkbox" name="status" value="1" @checked(old('status', $category->status ?? true))>
    Active — visible in the catalog
</label>

<div class="form-actions">
    <button class="btn primary" type="submit">
        <i class="bi bi-check-lg"></i>
        Save Category
    </button>
    <a class="btn secondary" href="{{ route('admin.categories.index') }}">Cancel</a>
</div>
