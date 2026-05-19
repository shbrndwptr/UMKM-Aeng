{{-- Volume --}}
<div class="mb-3">
    <label for="volume" class="form-label is-required">{{ tr('volume') }}</label>
    <input type="number" id="volume" name="volume" step="0.01" placeholder="e.g. 1"
        class="form-control @error('volume') is-invalid @enderror"
        value="{{ old('volume', $waterUsagePrice->volume ?? '') }}" required>
    @error('volume')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Unit --}}
<div class="mb-3">
    <label for="unit_id" class="form-label is-required">{{ tr('unit') }}</label>
    <select name="unit_id" id="unit_id" class="form-control basic-select2 @error('unit_id') is-invalid @enderror" required>
        <option value="">{{ tr('choose_unit') }}</option>
        @foreach ($units as $unit)
            <option value="{{ $unit->id }}"
                {{ old('unit_id', $waterUsagePrice->unit_id ?? '') == $unit->id ? 'selected' : '' }}>
                {{ $unit->name }}
            </option>
        @endforeach
    </select>
    @error('unit_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Price --}}
<div class="mb-3">
    <label for="price" class="form-label is-required">{{ tr('price') }}</label>
    <input type="text" id="price" name="price" step="0.01"
        class="form-control format-rupiah @error('price') is-invalid @enderror"
        value="{{ old('price', $waterUsagePrice->price ?? '') }}" required>
    @error('price')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Description --}}
<div class="mb-3">
    <label for="description" class="form-label">{{ tr('description') }}</label>
    <textarea id="description" name="description" rows="3"
        class="form-control @error('description') is-invalid @enderror">{{ old('description', $waterUsagePrice->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
