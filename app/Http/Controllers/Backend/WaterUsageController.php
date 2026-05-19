<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Models\Unit;
use App\Models\WaterUsage;
use Exception;
use Illuminate\Http\Request;

class WaterUsageController extends Controller
{
    public function index(Request $request)
    {
        // Ambil filter dari request
        $date_start = $request->date_start;
        $date_end = $request->date_end;
        $search = $request->search;

        // Query utama
        $waterUsages = WaterUsage::forUmkm()
            ->with(['user', 'umkm', 'unit'])
            ->when($search, function ($query, $search) {
                $query->whereHas('umkm', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                })
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhere('id', 'like', "%{$search}%");
            })
            ->when($date_start, function ($query, $date_start) {
                $query->whereDate('created_at', '>=', $date_start);
            })
            ->when($date_end, function ($query, $date_end) {
                $query->whereDate('created_at', '<=', $date_end);
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        // Jika tombol export diklik
        if ($request->action === 'export') {
            return $this->export($request);
        }

        // SweetAlert konfirmasi delete
        $title = 'Delete Water Usage!';
        $text = "Are you sure you want to delete?";
        confirmDelete($title, $text);

        return beView('water-usages.index', compact('waterUsages', 'date_start', 'date_end', 'search'));
    }


    public function create()
    {
        $umkms = Umkm::where('status', 'Active')->get(['id', 'name']);
        $units = Unit::where('status', 'Active')->get(['id', 'name']);

        return beView('water-usages.create', compact('umkms', 'units'));
    }

    public function store(Request $request)
    {
        $request->merge(['price' => clear_currency($request->price), 'usage_volume' => clear_currency($request->usage_volume), 'total' => clear_currency($request->total)]);

        $request->validate([
            'umkm_id'       => 'required|exists:umkms,id',
            'usage_volume'  => 'required|numeric|min:0',
            'unit_id'       => 'required|exists:units,id',
            'price'         => 'required|numeric|min:0',
            // 'subtotal'      => 'required|numeric|min:0',
            'tax_rates'     => 'nullable|numeric|min:0',
            'tax_amount'    => 'nullable|numeric|min:0',
            'total'         => 'required|numeric|min:0',
            'bill_date'     => 'required',
            'status'        => 'required|string',
        ]);

        $subtotal = $request->usage_volume * $request->price;
        $total = $subtotal;

        WaterUsage::create([
            'user_id'       => auth('web')->id(),
            'umkm_id'       => $request->umkm_id,
            'usage_volume'  => $request->usage_volume,
            'unit_id'       => $request->unit_id,
            'price'         => $request->price,
            'subtotal'      => $subtotal,
            'tax_rates'     => $request->tax_rates,
            'tax_amount'    => $request->tax_amount,
            'total'         => $total,
            'bill_date'     => $request->bill_date,
            'status'        => $request->status,
        ]);

        return redirectTo('water-usages.index', 'saved');
    }

    public function edit(WaterUsage $waterUsage)
    {
        $umkms = Umkm::where('status', 'Active')->get(['id', 'name']);
        $units = Unit::where('status', 'Active')->get(['id', 'name']);

        return beView('water-usages.edit', compact('waterUsage', 'umkms', 'units'));
    }

    public function update(Request $request, WaterUsage $waterUsage)
    {

        $request->merge(['price' => clear_currency($request->price), 'usage_volume' => clear_currency($request->usage_volume), 'total' => clear_currency($request->total)]);

        $request->validate([
            'umkm_id'       => 'required|exists:umkms,id',
            'usage_volume'  => 'required|numeric|min:0',
            'unit_id'       => 'required|exists:units,id',
            'price'         => 'required|numeric|min:0',
            'bill_date'     => 'required|date',
            'status'        => 'required|string',
        ]);

        $subtotal = $request->usage_volume * $request->price;
        $total = $subtotal;

        $waterUsage->update([
            'umkm_id'       => $request->umkm_id,
            'usage_volume'  => $request->usage_volume,
            'unit_id'       => $request->unit_id,
            'price'         => $request->price,
            'subtotal'      => $subtotal,
            'tax_rates'     => 0,
            'tax_amount'    => 0,
            'total'         => $total,
            'bill_date'     => $request->bill_date,
            'status'        => $request->status,
        ]);

        return redirectTo('water-usages.index', 'updated');
    }

    public function destroy(WaterUsage $waterUsage)
    {
        $waterUsage->delete();
        return redirectTo('water-usages.index', 'deleted');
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

            $data = WaterUsage::forUmkm()
                ->with(['user', 'umkm', 'unit'])
                ->when($search, function ($query, $search) {
                    $query->whereHas('umkm', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                        ->orWhereHas('user', function ($q) use ($search) {
                            $q->where('name', 'like', "%{$search}%");
                        })
                        ->orWhere('id', 'like', "%{$search}%");
                })
                ->when($date_start && $date_end, function ($q) use ($date_start, $date_end) {
                    $q->whereBetween('created_at', [$date_start, $date_end . ' 23:59:59']);
                })
                ->when($date_start && !$date_end, function ($q) use ($date_start) {
                    $q->whereDate('created_at', '>=', $date_start);
                })
                ->when($date_end && !$date_start, function ($q) use ($date_end) {
                    $q->whereDate('created_at', '<=', $date_end);
                })
                ->orderBy('created_at', 'desc')
                ->get();

            // Statistik tambahan (opsional)
            $totalUsage = $data->sum('usage_amount');
            $totalRecords = $data->count();

            $stats = [
                'total_usage' => $totalUsage,
                'total_records' => $totalRecords,
            ];

            $viewData = compact('data', 'date_start', 'date_end', 'search', 'stats');

            // Render ke view export (bisa untuk PDF, Excel, atau preview)
            return beView('water-usages.export', $viewData);

            // Kalau mau langsung generate PDF:
            // $pdf = Pdf::loadView('backend.water-usages.export', $viewData)
            //     ->setPaper('a4', 'portrait');
            // return $pdf->download('water-usage-report.pdf');
        } catch (Exception $e) {
            toast('Oops', 'Terjadi kesalahan saat mengekspor data');
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data: ' . $e->getMessage());
        }
    }
}
