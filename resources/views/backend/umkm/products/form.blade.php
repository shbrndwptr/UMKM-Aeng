@if (auth('web')->user()->type == 'admin')
    <div class="mb-3">
        <label for="umkm_id" class="form-label is-required">UMKM</label>
        <select name="umkm_id" id="umkm_id" class="form-control basic-select2 @error('umkm_id') is-invalid @enderror">
            <option value=""></option>
            @foreach ($umkms as $umkm)
                <option value="{{ $umkm->id }}"
                    {{ old('umkm_id', $umkmProduct->umkm_id ?? '') == $umkm->id ? 'selected' : '' }}>
                    {{ $umkm->name }}
                </option>
            @endforeach
        </select>
        @error('umkm_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif

<div class="mb-3">
    <label for="unit_id" class="form-label is-required">{{ tr('unit') }}</label>
    <select name="unit_id" id="unit_id" class="form-control basic-select2 @error('unit_id') is-invalid @enderror">
        <option value=""></option>
        @foreach ($units as $unit)
            <option value="{{ $unit->id }}"
                {{ old('unit_id', $umkmProduct->unit_id ?? '') == $unit->id ? 'selected' : '' }}>
                {{ $unit->name }}
            </option>
        @endforeach
    </select>
    @error('unit_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="category_id" class="form-label is-required">{{ tr('category') }}</label>
    <select name="category_id" id="category_id"
        class="form-control basic-select2 @error('category_id') is-invalid @enderror">
        <option value=""></option>
        @foreach ($categories as $cat)
            <option value="{{ $cat->id }}"
                {{ old('category_id', $umkmProduct->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                {{ $cat->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- <div class="mb-3">
    <label for="sku" class="form-label is-required">SKU</label>
    <input type="text" name="sku" id="sku" class="form-control @error('sku') is-invalid @enderror" placeholder="e.g tehmanis-001"
        value="{{ old('sku', $umkmProduct->sku ?? '') }}" readonly>
    @error('sku')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div> --}}

<div class="mb-3">
    <label for="name" class="form-label is-required">{{ tr('name') }}</label>
    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
        placeholder="e.g Teh Manis" value="{{ old('name', $umkmProduct->name ?? '') }}">
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="price" class="form-label is-required">{{ tr('price') }}</label>
    <input type="text" name="price" id="price"
        class="form-control format-rupiah @error('price') is-invalid @enderror" placeholder="e.g 5000"
        value="{{ formatRupiah(old('price', $umkmProduct->price ?? 0), '') }}">
    @error('price')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- <div class="mb-3">
    <label for="tax_included" class="form-label is-required">Tax Included</label>
    <select name="tax_included" id="tax_included" class="form-control @error('tax_included') is-invalid @enderror">
        <option value="1" {{ old('tax_included', $umkmProduct->tax_included ?? '') == 1 ? 'selected' : '' }}>Yes
        </option>
        <option value="0" {{ old('tax_included', $umkmProduct->tax_included ?? '') == 0 ? 'selected' : '' }}>No
        </option>
    </select>
    @error('tax_included')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div> --}}

<div class="mb-3">
    <label for="image"
        class="form-label {{ isset($umkmProduct) ? '' : 'is-required' }}">{{ tr('image') }}</label>
    <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
    @if ($umkmProduct->image ?? false)
        <img src="{{ asset('storage/' . $umkmProduct->image) }}" class="img-fluid my-2" style="width: 200px;"
            alt="">
    @endif
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label is-required">Status</label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
        <option value="Active" {{ old('status', $umkmProduct->status ?? '') == 'Active' ? 'selected' : '' }}>Active
        </option>
        <option value="Inactive" {{ old('status', $umkmProduct->status ?? '') == 'Inactive' ? 'selected' : '' }}>
            Inactive</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
