@props(['productId', 'product', 'price' => 0, 'qty' => 1, 'total' => 0, 'note' => '', 'i' => 0])

<div class="col-12 col-sm-6 item-card mb-2" data-id="{{ $productId }}">
    <div class="card shadow-sm border">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="mb-0 fw-bold">{{ $product->name }}</h6>
                <span class="badge bg-primary">@ {{ formatRupiah($price) }}</span>
            </div>

            <input type="hidden" name="product_id[]" value="{{ $productId }}">
            <input type="hidden" name="price[]" value="{{ $price }}">

            <div class="mb-2">
                <textarea name="note[]" placeholder="Note (optional)" class="form-control" rows="2">{{ $note }}</textarea>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <div class="input-group input-group-sm w-50">
                    <button type="button" class="btn btn-danger btn-decrement">
                        <i class="bx bx-minus" style="font-size: 12px;"></i>
                    </button>
                    <input type="text"
                        class="form-control text-center form-qty @error('quantity.' . $i) is-invalid @enderror"
                        name="quantity[]" value="{{ $qty }}" required>
                    <button type="button" class="btn btn-success btn-increment">
                        <i class="bx bx-plus"></i>
                    </button>
                </div>

                <div class="text-end">
                    <input type="hidden" class="form-total" name="total[]" value="{{ $total }}">
                    <span class="fw-bold text-success item-total">{{ formatRupiah($total) }}</span>
                </div>
            </div>

            <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-remove">
                <i class="icon-base bx bx-trash me-1"></i>{{ tr('remove') }}
            </button>
        </div>
    </div>
</div>
