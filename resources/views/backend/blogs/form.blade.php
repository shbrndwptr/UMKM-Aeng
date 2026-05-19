<div class="mb-3">
    <label for="title" class="form-label is-required">{{ tr('title') }}</label>
    <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
        placeholder="e.g Panduan Memulai Bisnis Online"
        value="{{ old('title', $blog->title ?? '') }}">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- <div class="mb-3">
    <label for="slug" class="form-label is-required">Slug</label>
    <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror"
        placeholder="e.g panduan-memulai-bisnis-online"
        value="{{ old('slug', $blog->slug ?? '') }}">
    @error('slug')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div> --}}

<div class="mb-3">
    <label for="short_description" class="form-label is-required">{{ tr('short_description') }}</label>
    <textarea name="short_description" id="short_description" rows="3"
        class="form-control @error('short_description') is-invalid @enderror"
        placeholder="Tuliskan deskripsi singkat...">{{ old('short_description', $blog->short_description ?? '') }}</textarea>
    @error('short_description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="content" class="form-label is-required">{{ tr('content') }}</label>
    <textarea name="content" id="content" rows="6"
        class="form-control @error('content') is-invalid @enderror"
        placeholder="Tuliskan konten lengkap...">{{ old('content', $blog->content ?? '') }}</textarea>
    @error('content')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="thumbnail" class="form-label {{ isset($blog) ? '' : 'is-required' }}">{{ tr('thumbnail') }}</label>
    <input type="file" name="thumbnail" id="thumbnail"
        class="form-control @error('thumbnail') is-invalid @enderror">
    @if ($blog->thumbnail ?? false)
        <img src="{{ asset('storage/' . $blog->thumbnail) }}" class="img-fluid my-2" style="width: 200px;" alt="">
    @endif
    @error('thumbnail')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="post_date" class="form-label is-required">{{ tr('post_date') }}</label>
    <input type="datetime-local" name="post_date" id="post_date"
        class="form-control @error('post_date') is-invalid @enderror"
        value="{{ old('post_date', isset($blog->post_date) ? \Carbon\Carbon::parse($blog->post_date)->format('Y-m-d\TH:i') : '') }}">
    @error('post_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label is-required">Status</label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
        <option value="Publish" {{ old('status', $blog->status ?? '') == 'Publish' ? 'selected' : '' }}>Publish</option>
        <option value="Unpublish" {{ old('status', $blog->status ?? '') == 'Unpublish' ? 'selected' : '' }}>Unpublish</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
