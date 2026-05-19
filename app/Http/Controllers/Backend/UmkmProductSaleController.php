<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\UmkmProduct;
use App\Models\UmkmProductSale;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UmkmProductSaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;
        $date_start = $request->date_start;
        $date_end   = $request->date_end;

        $sales = UmkmProductSale::forUmkm()
            ->with(['user', 'umkm', 'items'])
            ->when($search, function ($query, $search) {
                $query->where('code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('umkm', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->when($date_start && $date_end, function ($q) use ($date_start, $date_end) {
                $q->whereBetween('transaction_date', [$date_start, $date_end . ' 23:59:59']);
            })
            ->when($date_start && !$date_end, function ($q) use ($date_start) {
                $q->whereDate('transaction_date', '>=', $date_start);
            })
            ->when($date_end && !$date_start, function ($q) use ($date_end) {
                $q->whereDate('transaction_date', '<=', $date_end);
            })->orderByDesc('transaction_date')->paginate(20);

        if ($request->action == 'export') {
            return $this->export($request);
        }

        // 🧾 Konfirmasi hapus (optional)
        $title = 'Delete Sale!';
        $text = "Are you sure you want to delete this sale record?";
        confirmDelete($title, $text);

        return beView('umkm.sales.index', compact('sales', 'date_start', 'date_end', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = UmkmProduct::forUmkm()->get(['id', 'category_id', 'name', 'price', 'image'])->groupBy('category_id');
        $umkms = Umkm::where('status', 'Active')->get(['id', 'name']);

        return beView('umkm.sales.create', compact('products', 'umkms'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->merge([
            'quantity'       => clear_currency($request->quantity),
            'price'          => clear_currency($request->price),
            'total'          => clear_currency($request->total),
            // 'grand_total'    => clear_currency($request->grand_total),
            'payment_amount' => clear_currency($request->payment_amount),
            // 'return_amount'  => clear_currency($request->return_amount),
        ]);

        $request->validate([
            'customer_name'   => 'required|string|max:255',
            'product_id'      => 'required|array',
            'product_id.*'    => 'exists:umkm_products,id',
            'quantity'        => 'required|array',
            'quantity.*'      => 'integer|min:1',
            'price'           => 'required|array',
            'price.*'         => 'integer|min:0',
            'total'           => 'required|array',
            'total.*'         => 'integer|min:0',
            'note'            => 'nullable|array',
            // 'grand_total'     => 'required|integer|min:0',
            'payment_amount'  => 'required|integer|min:0',
            // 'return_amount'   => 'nullable|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $itemsData = [];

            foreach ($request->product_id as $index => $productId) {
                $product = UmkmProduct::findOrFail($productId);

                $qty   = $request->quantity[$index];
                $price = $product->price;
                $total = $qty * $price;

                $subtotal += $total;

                $itemsData[] = [
                    'umkm_product_id' => $product->id,
                    'quantity'   => $qty,
                    'price'      => $price,
                    'total'      => $total,
                    'note'       => $request->note[$index] ?? null,
                ];
            }

            $grandTotal = $subtotal;

            $paymentAmount = $request->payment_amount;
            $returnAmount  = max($paymentAmount - $grandTotal, 0);

            if ($paymentAmount < $grandTotal) {
                DB::rollBack();
                return back()
                    ->withInput()
                    ->withErrors(['payment_amount' => 'payment_amount_is_not_enough.']);
            }

            $sale = UmkmProductSale::create([
                'code' => 'UMKMS-' . date("ymdhis"),
                'umkm_id' => $request->umkm_id ?? auth('web')->user()->umkm_id,
                'umkm_user_id' => auth()->id(),
                'customer_name'  => $request->customer_name,
                'subtotal'    => $subtotal,
                'total'    => $grandTotal,
                'payment_amount' => $paymentAmount,
                'return_amount'  => $returnAmount,
                'transaction_date' => now(),
                'status' => $request->status ?? "Paid"
            ]);

            $sale->items()->createMany($itemsData);

            DB::commit();

            return redirectTo('umkm-product-sales.index', 'saved');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors(['payment_amount' => $e->getMessage()]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(UmkmProductSale $umkmProductSale)
    {
        $sale = $umkmProductSale->load('umkm', 'user', 'items');

        return beView('umkm.sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UmkmProductSale $umkmProductSale)
    {
        // dd($umkmProductSale);
        $sale = $umkmProductSale->load('umkm', 'user', 'items');
        $umkms = Umkm::where('status', 'Active')->get(['id', 'name']);
        $products = UmkmProduct::forUmkm()->get(['id', 'category_id', 'name', 'price', 'image'])->groupBy('category_id');

        return beView('umkm.sales.edit', compact('sale', 'umkms', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UmkmProductSale $umkm_product_sale)
    {
        $request->merge([
            'quantity'       => clear_currency($request->quantity),
            'price'          => clear_currency($request->price),
            'total'          => clear_currency($request->total),
            'payment_amount' => clear_currency($request->payment_amount),
        ]);

        $request->validate([
            'customer_name'   => 'required|string|max:255',
            'product_id'      => 'required|array',
            'product_id.*'    => 'exists:umkm_products,id',
            'quantity'        => 'required|array',
            'quantity.*'      => 'integer|min:1',
            'total'           => 'required|array',
            'total.*'         => 'integer|min:0',
            'note'            => 'nullable|array',
            'payment_amount'  => 'required|integer|min:0',
        ]);

        DB::beginTransaction();

        try {
            $subtotal = 0;
            $itemsData = [];
            $existingItemIds = [];

            // Process each item in the request
            foreach ($request->product_id as $index => $productId) {
                $product = UmkmProduct::findOrFail($productId);

                $qty   = $request->quantity[$index];
                $price = $product->price;
                $total = $qty * $price;

                $subtotal += $total;

                // Check if this is an existing item (has item_id in request)
                if ($request->has('item_id') && isset($request->item_id[$index])) {
                    $itemId = $request->item_id[$index];
                    $existingItem = $umkm_product_sale->items()->find($itemId);

                    if ($existingItem) {
                        // Update existing item
                        $existingItem->update([
                            'umkm_product_id' => $product->id,
                            'quantity' => $qty,
                            'price' => $price,
                            'total' => $total,
                            'note' => $request->note[$index] ?? null,
                        ]);
                        $existingItemIds[] = $itemId;
                        continue;
                    }
                }

                // If not an existing item, add to create array
                $itemsData[] = [
                    'umkm_product_id' => $product->id,
                    'quantity' => $qty,
                    'price' => $price,
                    'total' => $total,
                    'note' => $request->note[$index] ?? null,
                ];
            }

            // Calculate totals
            $grandTotal = $subtotal;
            $paymentAmount = $request->payment_amount;
            $returnAmount = max($paymentAmount - $grandTotal, 0);

            // Validate payment
            if ($paymentAmount < $grandTotal) {
                DB::rollBack();
                return back()
                    ->withInput()
                    ->withErrors(['payment_amount' => 'Payment amount is not enough.']);
            }

            $umkm_product_sale->items()->delete();
            // Delete items that were removed from the form
            if ($request->has('item_id')) {
                $umkm_product_sale->items()
                    ->whereNotIn('id', $existingItemIds)
                    ->delete();
            }

            // Create new items
            if (!empty($itemsData)) {
                $umkm_product_sale->items()->createMany($itemsData);
            }

            // Update the sale record
            $umkm_product_sale->update([
                'customer_name' => $request->customer_name,
                'subtotal' => $subtotal,
                'total' => $grandTotal,
                'payment_amount' => $paymentAmount,
                'return_amount' => $returnAmount,
                'status' => $request->status ?? "Paid"
            ]);

            DB::commit();

            return redirectTo('umkm-product-sales.index', 'updated');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()
                ->withInput()
                ->withErrors(['payment_amount' => $e->getMessage()]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(UmkmProductSale $umkmProductSale)
    {
        //
    }

    public function export(Request $request)
    {
        try {
            $request->validate([
                'date_start' => 'nullable|date',
                'date_end' => 'nullable|date|after_or_equal:date_start',
                'search' => 'nullable|string|max:100',
            ]);

            $date_start = $request->date_start;
            $date_end = $request->date_end;
            $search = $request->search;

            $data = UmkmProductSale::forUmkm()
                ->with(['user', 'umkm', 'items'])
                ->when($search, function ($query, $search) {
                    $query->where('code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('umkm', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        });
                })
                ->when($date_start && $date_end, function ($q) use ($date_start, $date_end) {
                    $q->whereBetween('transaction_date', [$date_start, $date_end . ' 23:59:59']);
                })
                ->when($date_start && !$date_end, function ($q) use ($date_start) {
                    $q->whereDate('transaction_date', '>=', $date_start);
                })
                ->when($date_end && !$date_start, function ($q) use ($date_end) {
                    $q->whereDate('transaction_date', '<=', $date_end);
                })
                ->where('status', 'Paid')
                ->orderBy('transaction_date', 'desc')
                ->get();

            // 🔢 Statistik tambahan (opsional)
            $totalSales = $data->sum('total');
            $totalRecords = $data->count();

            $stats = [
                'total_sales' => $totalSales,
                'total_records' => $totalRecords,
            ];

            $viewData = compact('data', 'date_start', 'date_end', 'search', 'stats');

            // 🧾 Bisa langsung tampilkan view export (HTML preview)
            return beView('umkm.sales.export', $viewData);

            // 🧠 Kalau nanti mau dijadikan PDF tinggal aktifkan:
            // $pdf = Pdf::loadView('umkm.sales.export', $viewData)
            //     ->setPaper('a4', 'landscape');
            // return $pdf->download('umkm-product-sales-report.pdf');

        } catch (\Exception $e) {
            toast('Oops', 'Terjadi kesalahan saat mengekspor data');
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data: ' . $e->getMessage());
        }
    }
}
