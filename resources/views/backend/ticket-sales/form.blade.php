<div class="row g-2">
    <div class="col-12 col-xl-8">
        <div class="card">
            <div class="card-body">
                <p class="fs-5 text-black fw-bold">{{ tr('purchased_item') }}</p>
                <div class="row g-3">
                    @foreach ($tickets as $x => $item)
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

                                    {{-- error untuk quantity per item --}}
                                    @error('quantity.' . $x)
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-4">
        <div class="card">
            <div class="card-body">
                <p class="fs-5 text-black fw-bold">{{ tr('payment_information') }}</p>

                <div class="mb-3">
                    <label for="total" class="form-label">Total</label>
                    <input type="text" name="grand_total" class="form-control format-rupiah" id="total"
                        value="{{ old('grand_total', 0) }}" disabled>
                </div>

                <div class="mb-3">
                    <label for="paymentAmount" class="form-label">{{ tr('payment_amount') }}</label>
                    <input type="text"
                        class="form-control format-rupiah @error('payment_amount') is-invalid @enderror"
                        id="paymentAmount" name="payment_amount" placeholder="0"
                        value="{{ old('payment_amount', 0) }}">
                    @error('payment_amount')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="return_amount" class="form-label">{{ tr('return_amount') }}</label>
                    <input type="text" name="return_amount" class="form-control format-rupiah" id="returnAmount"
                        value="{{ old('return_amount', 0) }}" disabled>
                </div>
            </div>
            <div class="card-footer text-end">
                <button type="submit" id="btnCheckout" class="btn btn-primary" disabled>[Enter]
                    {{ tr('checkout') }}</button>
            </div>
        </div>
    </div>
</div>


@push('script')

    @if (count($tickets) < 1)
        <script>
            Swal.fire({
                icon: 'warning',
                title: '{{ tr('ticket_not_found') }}',
                text: '{{ tr('no_ticket_available_desc') }}',
            }).then((result) => {
                // redirect setelah klik OK
                window.location.href = "{{ route('tickets.create') }}";
            });
        </script>
    @endif

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const btnCheckout = document.getElementById('btnCheckout');

            const rupiah = (number) => {
                return new Intl.NumberFormat("id-ID", {
                    style: "currency",
                    currency: "IDR"
                }).format(number);
            };

            function recalc() {
                let grandTotal = 0;

                document.querySelectorAll(".item-card").forEach((card) => {
                    let qtyInput = card.querySelector(".form-qty");
                    let priceInput = card.querySelector("input[name='price[]']");
                    let totalInput = card.querySelector(".form-total");
                    let totalLabel = card.querySelector(".item-total");

                    let qty = parseInt(qtyInput.value) || 0;
                    let price = parseInt(priceInput.value) || 0;
                    let total = qty * price;

                    // simpan ke hidden input
                    totalInput.value = total;

                    // tampilkan ke label total
                    totalLabel.textContent = rupiah(total);

                    grandTotal += total;
                });

                // set grand total
                document.getElementById("total").value = rupiah(grandTotal);

                // hitung kembalian
                let paymentAmount = parseInt(document.getElementById("paymentAmount").value.replace(/\D/g, "")) ||
                    0;
                let returnAmount = paymentAmount - grandTotal;

                if (returnAmount < 0 || grandTotal < 1) {
                    btnCheckout.setAttribute('disabled', 'true');
                } else {
                    btnCheckout.removeAttribute('disabled');
                }

                document.getElementById("returnAmount").value = rupiah(returnAmount >= 0 ? returnAmount : 0);
            }

            // tombol + -
            document.querySelectorAll(".btn-increment").forEach((btn) => {
                btn.addEventListener("click", function() {
                    let input = this.parentElement.querySelector(".form-qty");
                    let value = parseInt(input.value) || 0;
                    input.value = value + 1;
                    recalc();
                });
            });

            document.querySelectorAll(".btn-decrement").forEach((btn) => {
                btn.addEventListener("click", function() {
                    let input = this.parentElement.querySelector(".form-qty");
                    let value = parseInt(input.value) || 0;
                    if (value > 0) input.value = value - 1;
                    recalc();
                });
            });

            // kalau user ketik manual di quantity
            document.querySelectorAll(".form-qty").forEach((input) => {
                input.addEventListener("input", recalc);

                input.addEventListener("blur", (e) => {
                    if (e.target.value === "") {
                        e.target.value = 0;
                    }
                });
            });


            // kalau user isi Payment Amount
            document.getElementById("paymentAmount").addEventListener("input", function() {
                this.value = this.value.replace(/\D/g, ""); // biar angka saja
                recalc();
            });

            // hitung pertama kali
            recalc();
        });
    </script>
@endpush
