{{-- Name --}}
<div class="mb-3">
    <label for="name" class="form-label is-required">{{ tr('name') }}</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="e.g Makanan"
        value="{{ old('name', $productCategory->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Description --}}
<div class="mb-3">
    <label for="description" class="form-label optional">{{ tr('description') }}</label>
    <textarea id="description" name="description" rows="3"
        class="form-control @error('description') is-invalid @enderror">{{ old('description', $productCategory->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Status --}}
<div class="mb-3">
    <label for="status" class="form-label is-required">{{ tr('status') }}</label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
        <option value="Active"
            {{ old('status', $productCategory->status ?? 'Active') == 'Active' ? 'selected' : '' }}>
            {{ tr('active') }}
        </option>
        <option value="Inactive"
            {{ old('status', $productCategory->status ?? 'Active') == 'Inactive' ? 'selected' : '' }}>
            {{ tr('inactive') }}
        </option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
