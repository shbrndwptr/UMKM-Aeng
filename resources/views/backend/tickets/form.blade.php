@if (empty($ticket?->code))
    <div class="mb-3">
        <label for="code" class="form-label is-required">{{ tr('code') }}</label>
        <input type="text" id="code" name="code" class="form-control @error('code') is-invalid @enderror"
            placeholder="TCK-001" value="{{ old('code', $ticket->code ?? 'TCK-' . date('ymdhis')) }}" required>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
@endif

<div class="mb-3">
    <label for="name" class="form-label is-required">{{ tr('name') }}</label>
    <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
        placeholder="VIP Ticket" value="{{ old('name', $ticket->name ?? '') }}" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="price" class="form-label is-required">{{ tr('price') }}</label>
    <input type="text" id="price" name="price"
        class="form-control format-rupiah @error('price') is-invalid @enderror" placeholder="100000"
        value="{{ old('price', formatRupiah($ticket->price ?? 0, '') ?? '') }}" required>
    @error('price')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- <div class="mb-3">
    <label for="unit_id" class="form-label is-required">{{ tr('unit') }}</label>
    <select name="unit_id" id="unit_id" class="form-control basic-select2 @error('unit_id') is-invalid @enderror"
        required>
        <option value="">{{ tr('choose_unit') }}</option>
        @foreach ($units as $unit)
            <option value="{{ $unit->id }}"
                {{ old('unit_id', $ticket->unit_id ?? '') == $unit->id ? 'selected' : '' }}>
                {{ $unit->name }}
            </option>
        @endforeach
    </select>
    @error('unit_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div> --}}

<div class="mb-3">
    <label for="description" class="form-label">{{ tr('description') }}</label>
    <textarea id="description" name="description" rows="3"
        class="form-control @error('description') is-invalid @enderror" placeholder="Extra notes...">{{ old('description', $ticket->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- <div class="form-check mb-3">
    <input type="checkbox" id="tax_included" name="tax_included"
        class="form-check-input @error('tax_included') is-invalid @enderror" value="1"
        {{ old('tax_included', $ticket->tax_included ?? false) ? 'checked' : '' }}>
    <label for="tax_included" class="form-check-label">{{ tr('tax_included') }}</label>
    @error('tax_included')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div> --}}

<div class="mb-3">
    <label for="status" class="form-label is-required">{{ tr('status') }}</label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
        <option value="Active" {{ old('status', $ticket->status ?? 'Active') == 'Active' ? 'selected' : '' }}>
            {{ tr('active') }}
        </option>
        <option value="Inactive" {{ old('status', $ticket->status ?? 'Active') == 'Inactive' ? 'selected' : '' }}>
            {{ tr('inactive') }}
        </option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
