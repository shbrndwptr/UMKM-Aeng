<div class="mb-3">
    <label for="umkm_id" class="form-label is-required">UMKM</label>
    <select name="umkm_id" id="umkm_id" class="form-control basic-select2 @error('umkm_id') is-invalid @enderror"
        data-placeholder="{{ tr('choose_an_umkm') }}" required>
        <option value=""></option>
        @foreach ($umkms as $umkm)
            <option value="{{ $umkm->id }}"
                {{ old('umkm_id', $waterUsage->umkm_id ?? '') == $umkm->id ? 'selected' : '' }}>
                {{ $umkm->name }}
            </option>
        @endforeach
    </select>
    @error('umkm_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="bill_date" class="form-label is-required">{{ tr('bill_date') }}</label>
    <input type="date" name="bill_date" id="bill_date" placeholder="{{ tr('choose_a_bill_date') }}"
        class="form-control basic-flatpickr @error('bill_date') is-invalid @enderror"
        value="{{ old('bill_date', isset($waterUsage->bill_date) ? $waterUsage->bill_date : '') }}"
        required>
    @error('bill_date')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>


<div class="mb-3">
    <label for="usage_volume" class="form-label is-required">{{ tr('usage_volume') }}</label>
    <input type="number" step="0.01" name="usage_volume" id="usage_volume" placeholder="e.g 10"
        class="form-control @error('usage_volume') is-invalid @enderror"
        value="{{ formatRupiah(old('usage_volume', $waterUsage->usage_volume ?? 0), '') }}" required>
    @error('usage_volume')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="unit_id" class="form-label is-required">{{ tr('unit') }}</label>
    <select name="unit_id" id="unit_id" class="form-control basic-select2 @error('unit_id') is-invalid @enderror"
        required>
        <option value=""></option>
        @foreach ($units as $unit)
            <option value="{{ $unit->id }}"
                {{ old('unit_id', $waterUsage->unit_id ?? '') == $unit->id ? 'selected' : '' }}>
                {{ $unit->name }}
            </option>
        @endforeach
    </select>
    @error('unit_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="price" class="form-label is-required">{{ tr('price') }}</label>
    <input type="text" step="0.01" name="price" id="price" placeholder="e.g 5000"
        class="form-control format-rupiah @error('price') is-invalid @enderror"
        value="{{ formatRupiah(old('price', $waterUsage->price ?? 0), '') }}" required>
    @error('price')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- <div class="mb-3">
    <label for="subtotal" class="form-label is-required">Subtotal</label>
    <input type="number" step="0.01" name="subtotal" id="subtotal"
        class="form-control @error('subtotal') is-invalid @enderror"
        value="{{ old('subtotal', $waterUsage->subtotal ?? '') }}" required>
    @error('subtotal')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div> --}}

{{-- <div class="mb-3">
    <label for="tax_rates" class="form-label">Tax Rate (%)</label>
    <input type="number" step="0.01" name="tax_rates" id="tax_rates"
        class="form-control @error('tax_rates') is-invalid @enderror"
        value="{{ old('tax_rates', $waterUsage->tax_rates ?? '') }}">
    @error('tax_rates')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="tax_amount" class="form-label">Tax Amount</label>
    <input type="number" step="0.01" name="tax_amount" id="tax_amount"
        class="form-control @error('tax_amount') is-invalid @enderror"
        value="{{ old('tax_amount', $waterUsage->tax_amount ?? '') }}">
    @error('tax_amount')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div> --}}

<div class="mb-3">
    <label for="total" class="form-label is-required">Total</label>
    <input type="text" step="0.01" name="total" id="total"
        class="form-control format-rupiah @error('total') is-invalid @enderror"
        value="{{ old('total', $waterUsage->total ?? 0) }}" required readonly>
    @error('total')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="status" class="form-label is-required">Status</label>
    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror" required>
        <option value="unpaid" {{ old('status', $waterUsage->status ?? '') == 'unpaid' ? 'selected' : '' }}>{{ tr('unpaid') }}
        </option>
        <option value="paid" {{ old('status', $waterUsage->status ?? '') == 'paid' ? 'selected' : '' }}>{{ tr('paid') }}</option>
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            function hitungTotal() {
                let usage = parseFloat(document.getElementById('usage_volume').value) || 0;
                let priceRaw = document.getElementById('price').value;
                let price = parseFloat(priceRaw.replace(/\./g, '').replace(/,/g, '')) || 0;

                let total = usage * price;
                document.getElementById('total').value = formatRupiah(total);
            }

            document.getElementById('usage_volume').addEventListener('input', hitungTotal);
            document.getElementById('price').addEventListener('input', hitungTotal);

            // trigger awal kalau edit form
            hitungTotal();
        });
    </script>
@endpush
