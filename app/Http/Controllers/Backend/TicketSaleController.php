<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use App\Models\TicketSale;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

class TicketSaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        
        $date_start = $request->date_start;
        $date_end = $request->date_end;

        $ticketSales = TicketSale::with('user:id,name')
            ->when($date_start, function ($query, $date_start) {
                $query->whereDate('created_at', '>=', $date_start);
            })
            ->when($date_end, function ($query, $date_end) {
                $query->whereDate('created_at', '<=', $date_end);
            })
            ->orderBy('created_at', 'ASC')
            ->paginate(20);


        if ($request->action == 'export') {
            return $this->export($request);
        }

        return beView('ticket-sales.index', compact('ticketSales', 'date_start', 'date_end'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $tickets = Ticket::where('status', 'Active')->get(['id', 'name', 'price']);

        return beView('ticket-sales.create', compact('tickets'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->merge(['payment_amount' => clear_currency($request->payment_amount)]);

        $validated = $request->validate([
            'ticket_id'       => 'required|array',
            'ticket_id.*'     => 'exists:tickets,id',
            'quantity'        => 'required|array',
            'quantity.*'      => 'integer|min:0',
            'price'           => 'required|array',
            'price.*'         => 'numeric|min:0',
            'payment_amount'  => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $grandTotal = 0;
            $items = [];

            foreach ($request->ticket_id as $index => $ticketId) {
                $ticket = Ticket::find($ticketId);

                $qty = (int) $request->quantity[$index];
                $price = $ticket->price;

                $subtotal = $qty * $price;
                $total = $subtotal;

                if ($qty > 0) {
                    $grandTotal += $total;

                    $items[] = [
                        'ticket_id' => $ticket->id,
                        'quantity'  => $qty,
                        'price'     => $price,
                        'total'     => $total,
                    ];
                }
            }

            // Validate if no items added
            if (empty($items)) {
                return back()->withErrors(['quantity.0' => tr('choose_at_least_1_ticket')])->withInput();
            }

            // Validate if paid amount is not enough
            if ($request->payment_amount < $grandTotal) {
                return back()->withErrors(['payment_amount' => tr('payment_amount_not_enough')])->withInput();
            }

            $order = TicketSale::create([
                'code' => 'TCKP-' . date('ymdhis'),
                'transaction_date' => now(),
                'subtotal'          => $grandTotal,
                'total'          => $grandTotal,
                'payment_amount' => $request->payment_amount,
                'return_amount'  => $request->payment_amount - $grandTotal,
                'user_id'        => auth('web')->id(),
                'status' => 'Paid'
            ]);

            foreach ($items as $item) {
                $order->items()->create($item);
            }

            DB::commit();

            return redirectTo('ticket-sales.create', 'saved', tr('transaction_success'));
        } catch (Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(TicketSale $ticketSale)
    {
        return beView('ticket-sales.show', compact('ticketSale'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(TicketSale $ticketSale)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, TicketSale $ticketSale)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(TicketSale $ticketSale)
    {
        //
    }

    public function export(Request $request)
    {
        try {
            // Validasi input tanggal
            $request->validate([
                'date_start' => 'nullable|date',
                'date_end' => 'nullable|date|after_or_equal:date_start'
            ]);

            $date_start = Carbon::parse($request->date_start)->format('Y-m-d');
            $date_end = Carbon::parse($request->date_end)->format('Y-m-d');

            // Query data dengan relasi items dan ticket
            $data = TicketSale::with(['items.ticket'])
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

            // Hitung statistik tambahan
            $totalSales = $data->sum('total');
            $totalTransactions = $data->count();
            $totalTickets = $data->sum(function ($sale) {
                return $sale->items->sum('quantity');
            });

            $stats = [
                'total_sales' => $totalSales,
                'total_transactions' => $totalTransactions,
                'total_tickets' => $totalTickets
            ];

            // Data untuk view
            $viewData = compact('data', 'date_start', 'date_end', 'stats');

            // Generate PDF
            // $pdf = PDF::loadView('backend.ticket-sales.pdf', $viewData)
            //     ->setPaper('a4', 'portrait')
            //     ->setOptions([
            //         'isHtml5ParserEnabled' => true,
            //         'isRemoteEnabled' => true,
            //         'defaultFont' => 'sans-serif',
            //         'dpi' => 150
            //     ]);

            // // Nama file PDF
            // $filename = 'laporan-penjualan-tiket-' . ($date_start ?: 'all') . ($date_end ? '-to-' . $date_end : '') . '.pdf';

            // // Download PDF
            // return $pdf->download($filename);
            return beView('ticket-sales.export', $viewData);
        } catch (\Exception $e) {
            // dd($e->getMessage());
            return back()->with('error', 'Terjadi kesalahan saat mengekspor data: ' . $e->getMessage());
        }
    }
}
