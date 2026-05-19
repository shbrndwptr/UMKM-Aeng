{{-- Name --}}
<div class="mb-3">
    <label for="name" class="form-label is-required">{{ tr('name') }}</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name', $unit->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Description --}}
<div class="mb-3">
    <label for="description" class="form-label">{{ tr('description') }}</label>
    <textarea id="description" name="description" rows="3"
        class="form-control @error('description') is-invalid @enderror">{{ old('description', $unit->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Status --}}
<div class="mb-3">
    <label for="status" class="form-label is-required">{{ tr('status') }}</label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
        <option value="Active" {{ old('status', $unit->status ?? 'Active') == 'Active' ? 'selected' : '' }}>
            {{ tr('active') }}
        </option>
        <option value="Inactive" {{ old('status', $unit->status ?? 'Inactive') == 'Inactive' ? 'selected' : '' }}>
            {{ tr('inactive') }}
        </option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
