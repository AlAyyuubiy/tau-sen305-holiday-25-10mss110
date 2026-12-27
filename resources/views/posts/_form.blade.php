@csrf
<div class="space-y-4">
    <div>
        <label class="block text-sm font-medium mb-1">Title</label>
        <input type="text" name="title" value="{{ old('title', $post->title ?? '') }}" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Category</label>
        <select name="category_id" required class="w-full border rounded px-3 py-2 bg-white">
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((int) old('category_id', $post->category_id ?? 0) === $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Status</label>
        <select name="status" class="w-full border rounded px-3 py-2 bg-white">
            <option value="draft" @selected(old('status', $post->status ?? 'draft') === 'draft')>Draft</option>
            <option value="published" @selected(old('status', $post->status ?? 'draft') === 'published')>Published</option>
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium mb-1">Body</label>
        <textarea name="body" rows="8" required class="w-full border rounded px-3 py-2">{{ old('body', $post->body ?? '') }}</textarea>
    </div>
    <button type="submit" class="bg-slate-900 text-white px-5 py-2 rounded hover:bg-slate-800">{{ $submitLabel }}</button>
</div>
