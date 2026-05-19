<div class="row g-2 my-2">
    <div class="col-12 col-xl-8">
        <div class="card">
            <div class="card-body">
                <p class="fs-5 text-black fw-bold">{{ tr('purchased_item') }}</p>
                <div class="row g-3" id="formItems">
                    {{-- Jika ada old item, render ulang --}}
                    @if (old('product_id'))
                        @foreach (old('product_id') as $i => $productId)
                            @php
                                $product = \App\Models\UmkmProduct::find($productId);
                                if (!$product) {
                                    continue;
                                }
                                $price = old('price.' . $i, $product->price);
                                $qty = old('quantity.' . $i, 1);
                                $total = old('total.' . $i, $price * $qty);
                                $note = old('note.' . $i);
                            @endphp
                        @endforeach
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
                                            <input type="hidden" class="form-total" name="total[]"
                                                value="{{ $total }}">
                                            <span
                                                class="fw-bold text-success item-total">{{ formatRupiah($total) }}</span>
                                        </div>
                                    </div>

                                    <button type="button" class="btn btn-sm btn-outline-danger w-100 btn-remove">
                                        <i class="icon-base bx bx-trash me-1"></i>{{ tr('remove') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    @elseif(isset($sale))
                        @foreach ($sale->items as $i => $item)
                            @php
                                $product = $item->umkmProduct;
                                if (!$product) {
                                    continue;
                                }

                                $productId = $item->umkm_product_id;
                                $price = $item->price;
                                $qty = $item->quantity;
                                $total = $item->total;
                                $note = $item->note;
                            @endphp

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
                                                <input type="hidden" class="form-total" name="total[]"
                                                    value="{{ $total }}">
                                                <span
                                                    class="fw-bold text-success item-total">{{ formatRupiah($total) }}</span>
                                            </div>
                                        </div>

                                        <button type="button" data-id="{{ $productId }}"
                                            class="btn btn-sm btn-outline-danger w-100 btn-remove">
                                            <i class="icon-base bx bx-trash me-1"></i>{{ tr('remove') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                    <div class="col-12" id="noItemDesc">
                        {{ tr('no_item_added') }}
                    </div>
                    {{-- Produk --}}
                    {{-- <div class="col-12 col-sm-2 item-card cursor-pointer">
                        <button type="button" data-bs-toggle="modal" data-bs-target="#modalProduct"
                            class="btn btn-block btn-primary"><i class="icon-base bx bx-plus"></i>
                            {{ tr('add_item') }}</button>
                    </div> --}}
                    {{-- @foreach ($tickets as $x => $item)
                        <div class="col-12 col-sm-6 item-card">
                            <div class="card shadow-sm border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0 fw-bold">
                                            {{ $x + 1 }}. {{ $item->name }}
                                        </h6>
                                        <span class="badge bg-primary">
                                            @ {{ formatRupiah($item->price) }}
                                        </span>
                                    </div>

                                    <input type="hidden" name="ticket_id[]" value="{{ $item->id }}">
                                    <input type="hidden" name="price[]" value="{{ $item->price }}">

                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="input-group input-group-sm w-50">
                                            <button type="button" class="btn btn-danger btn-decrement">
                                                <i class="bx bx-minus" style="font-size: 12px;"></i></button>
                                            <input type="text"
                                                class="form-control text-center form-qty @error('quantity.' . $x) is-invalid @enderror"
                                                name="quantity[]" value="{{ old('quantity.' . $x, 0) }}" required>
                                            <button type="button" class="btn btn-success btn-increment">
                                                <i class="bx bx-plus"></i></button>
                                        </div>

                                        <div class="text-end">
                                            <input type="hidden" class="form-total" name="total[]"
                                                value="{{ old('total.' . $x, $item->price) }}">
                                            <span class="fw-bold text-success item-total">
                                                {{ formatRupiah($item->price) }}
                                            </span>
                                        </div>
                                    </div>
                                    @error('quantity.' . $x)
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach --}}
                </div>
                <div class="mt-3">
                    <button type="button" data-bs-toggle="modal" data-bs-target="#modalProduct"
                        class="btn btn-full btn-primary"><i class="icon-base bx bx-plus"></i>
                        {{ tr('add_item') }}</button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="card">
            <div class="card-body">
                <p class="fs-5 text-black fw-bold">{{ tr('payment_information') }}</p>

                @if (auth()->user()->type == 'admin')
                    <div class="mb-3">
                        <label for="umkm" class="form-label is-required">UMKM</label>
                        <select name="umkm_id" id="umkm"
                            class="form-control basic-select2 @error('umkm_id') is-invalid @enderror" required>
                            <option value=""></option>
                            @foreach ($umkms as $umkm)
                                <option value="{{ $umkm->id }}"
                                    {{ old('umkm_id', $sale->umkm_id ?? '') == $umkm->id ? 'selected' : '' }}>
                                    {{ $umkm->name }}
                                </option>
                            @endforeach
                            @error('umkm_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </select>
                    </div>
                @endif
                <div class="mb-3">
                    <label for="customer" class="form-label is-required">{{ tr('customer_name') }}</label>
                    <input type="text" name="customer_name" class="form-control" id="customer" required
                        value="{{ old('customer_name', $sale->customer_name ?? '') }}"
                        placeholder="{{ tr('enter_customer_name') }}">
                </div>

                <div class="mb-3">
                    <label for="total" class="form-label">Total</label>
                    <input type="text" name="grand_total" class="form-control format-rupiah" id="total"
                        value="{{ formatRupiah(old('grand_total', $sale->total ?? 0), '') }}" disabled>
                </div>

                <div class="mb-3">
                    <label for="paymentAmount" class="form-label is-required">{{ tr('payment_amount') }}</label>
                    <input type="text"
                        class="form-control format-rupiah @error('payment_amount') is-invalid @enderror" required
                        id="paymentAmount" name="payment_amount" placeholder="0"
                        value="{{ formatRupiah(old('payment_amount', $sale->payment_amount ?? 0), '') }}">
                    @error('payment_amount')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="returnAmount" class="form-label">{{ tr('return_amount') }}</label>
                    <input type="text" name="return_amount" class="form-control format-rupiah" id="returnAmount"
                        value="{{ old('return_amount', $sale->return_amount ?? 0) }}" disabled>
                </div>

                <div class="mb-3">
                    <label for="paymentStatus" class="form-label is-required">{{ tr('payment_status') }}</label>
                    <select name="status" id="paymentStatus" class="form-control" required
                        {{ isset($sale) && $sale->status == 'Paid' ? 'disabled' : '' }}>
                        <option value="Unpaid"
                            {{ old('status', $sale->status ?? 'Unpaid') == 'Unpaid' ? 'selected' : '' }}>
                            {{ tr('unpaid') }}
                        </option>
                        <option value="Paid"
                            {{ old('status', $sale->status ?? 'Unpaid') == 'Paid' ? 'selected' : '' }}>
                            {{ tr('paid') }}</option>
                    </select>
                </div>

            </div>
            <div class="card-footer text-end">
                <button type="submit" id="btnCheckout" class="btn btn-primary" disabled>[Enter]
                    {{ tr('checkout') }}</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalCenterTitle">{{ tr('products') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="input-group mb-3">
                    <input type="text" class="form-control" id="searchProduct"
                        placeholder="{{ tr('search') }}...">
                    <button class="btn btn-primary" type="button" id="btnSearchProduct"><i
                            class="bx bx-search"></i></button>
                </div>
                @foreach ($products as $items)
                    <h6 class="my-3">{{ ucfirst($items->first()->category->name) }}</h6>
                    <div class="row g-2">
                        @foreach ($items as $item)
                            <div class="col-12 col-sm-6 col-lg-4">
                                <div class="card shadow-sm border product-card">
                                    <div class="card-body d-flex flex-column align-items-center">
                                        {{-- Gambar produk --}}
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}"
                                            class="img-fluid rounded mb-2"
                                            style="height: 150px; width: 100%; object-fit: cover; max-width: 150px;">

                                        {{-- Nama produk --}}
                                        <h6 class="mb-1 text-center">{{ $item->name }}</h6>

                                        {{-- Harga --}}
                                        <p class="text-primary fw-bold mb-2 text-center">@
                                            {{ formatRupiah($item->price) }}</p>

                                        {{-- Tombol Add --}}
                                        <button type="button" class="btn w-100 btn-success add-product-btn"
                                            data-id="{{ $item->id }}"
                                            {{ isset($sale) && in_array($item->id, $sale->items()->pluck('umkm_product_id')->toArray()) ? 'disabled' : '' }}>
                                            <i class="icon-base bx bx-plus"></i>{{ tr('add') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                @endforeach
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@push('script')
    <script>
        $(document).ready(function() {
            const btnCheckout = $("#btnCheckout");

            const rupiah = (number) => {
                return new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR"
                }).format(number);
            };

            function recalc() {
                let grandTotal = 0;

                $("#formItems .item-card[data-id]").each(function() {
                    let qtyInput = $(this).find(".form-qty");
                    let priceInput = $(this).find("input[name='price[]']");
                    let totalInput = $(this).find(".form-total");
                    let totalLabel = $(this).find(".item-total");

                    let qty = parseInt(qtyInput.val()) || 0;
                    let price = parseInt(priceInput.val()) || 0;
                    let total = qty * price;

                    totalInput.val(total);
                    totalLabel.text(rupiah(total));

                    grandTotal += total;
                });

                $("#total").val(rupiah(grandTotal));

                let paymentAmount = parseInt($("#paymentAmount").val().replace(/\D/g, "")) || 0;
                let returnAmount = paymentAmount - grandTotal;

                if (returnAmount < 0 || grandTotal < 1) {
                    btnCheckout.prop('disabled', true);
                } else {
                    btnCheckout.prop('disabled', false);
                }

                $("#returnAmount").val(rupiah(returnAmount >= 0 ? returnAmount : 0));

                if(grandTotal > 0){
                    $("#noItemDesc").hide();
                }else{
                    $("#noItemDesc").show();
                }
            }

            // ==============================
            // Event Delegation
            // ==============================
            $(document).on('click', '.btn-increment', function() {
                let input = $(this).siblings('.form-qty');
                input.val(parseInt(input.val()) + 1);
                recalc();
            });

            $(document).on('click', '.btn-decrement', function() {
                let input = $(this).siblings('.form-qty');
                if (parseInt(input.val()) > 1) {
                    input.val(parseInt(input.val()) - 1);
                }
                recalc();
            });

            $(document).on('input', '.form-qty', function() {
                recalc();
            });

            $(document).on('click', '.btn-remove', function() {
                let id = $(this).data('id');
                $(`.item-card[data-id="${id}"]`).remove();
                $(`.add-product-btn[data-id="${id}"]`).removeAttr('disabled');
                recalc();
            });

            // ==============================
            // Handle tombol Add product
            // ==============================
            $(".add-product-btn").on("click", function() {
                const productId = $(this).data("id");
                const card = $(this).closest(".product-card");

                // Cek apakah produk sudah ada
                if ($(`#formItems .item-card[data-id='${productId}']`).length) return;

                const name = card.find("h6").text().trim();
                const priceText = card.find("p").text().replace(/[^\d]/g, "");
                const price = parseInt(priceText) || 0;

                const col = `
                            <div class="col-12 col-sm-6 item-card mb-2" data-id="${productId}">
                                <div class="card shadow-sm border">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="mb-0 fw-bold">${name}</h6>
                                            <span class="badge bg-primary">@ ${rupiah(price)}</span>
                                        </div>

                                        <input type="hidden" name="product_id[]" value="${productId}">
                                        <input type="hidden" name="price[]" value="${price}">

                                        <div class="mb-2">
                                            <textarea name="note[]" placeholder="Note (optional)" class="form-control" rows="2"></textarea>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="input-group input-group-sm w-50">
                                                <button type="button" class="btn btn-danger btn-decrement">
                                                    <i class="bx bx-minus" style="font-size: 12px;"></i>
                                                </button>
                                                <input type="text" class="form-control text-center form-qty" name="quantity[]" value="1" required>
                                                <button type="button" class="btn btn-success btn-increment">
                                                    <i class="bx bx-plus"></i>
                                                </button>
                                            </div>

                                            <div class="text-end">
                                                <input type="hidden" class="form-total" name="total[]" value="${price}">
                                                <span class="fw-bold text-success item-total">${rupiah(price)}</span>
                                            </div>
                                        </div>

                                        <button type="button" data-id="${productId}" class="btn btn-sm btn-outline-danger w-100 btn-remove">
                                            <i class="icon-base bx bx-trash me-1"></i>{{ tr('remove') }}
                                        </button>
                                    </div>
                                </div>
                            </div>
                        `;

                $("#formItems").append(col);

                // Disable tombol Add
                $(this).attr("disabled", true);

                recalc();
            });

            // ==============================
            // Payment input
            // ==============================
            $("#paymentAmount").on("input", function() {
                this.value = this.value.replace(/\D/g, "");
                recalc();
            });

            // Hitung pertama kali
            recalc();
        });
    </script>
@endpush
