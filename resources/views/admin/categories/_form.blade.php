@csrf
<label>Name
    <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required>
</label>
<label>Description
    <textarea name="description" required>{{ old('description', $category->description ?? '') }}</textarea>
</label>
<label class="check">
    <input type="checkbox" name="status" value="1" @checked(old('status', $category->status ?? true))>
    Active
</label>
<div class="actions">
    <button class="btn primary" type="submit">Save Category</button>
    <a class="btn secondary" href="{{ route('admin.categories.index') }}">Cancel</a>
</div>
