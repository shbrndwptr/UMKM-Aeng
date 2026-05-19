<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\TicketSaleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $page = 'dashboard.index';

        if (auth('web')->check()) {

            // dd(auth('web')->user());
            if (auth('web')->user()->getRoleId() == 2) {
                // return redirectTo('ticket-sales.create');
            } else if (auth('web')->user()->getRoleId() == 4 || auth('web')->user()->type == 'umkm') {
                // return redirectTo('umkm-product-sales.create');
                $page = "umkm";
                return redirectTo('umkm-product-sales.create');
            }
        }

        $dateStart = $request->date_start ?? Carbon::now()->subDays(30);
        $dateEnd = $request->date_end ?? Carbon::now();

        $query = TicketSaleItem::selectRaw('DATE(ticket_sales.created_at) as date, SUM(quantity) as total')
            ->join('ticket_sales', 'ticket_sale_items.ticket_sale_id', '=', 'ticket_sales.id')
            ->groupBy('date')
            ->orderBy('date');

        if ($dateStart && $dateEnd) {
            $query->whereBetween('ticket_sales.created_at', [$dateStart, $dateEnd]);
        }

        $data = $query->get();

        $dates = $data->pluck('date');
        $totals = $data->pluck('total');

        return beView($page, compact('dates', 'totals', 'dateStart', 'dateEnd'));
    }

    public function changeLang(Request $request, $lang)
    {
        $availableLanguages = ['en', 'id'];
        if (!in_array($lang, $availableLanguages)) {
            toast(tr('Invalid language option'));
            return redirect()->back()->with('error', 'Bahasa tidak valid!');
        }

        Session::put('app_locale', $lang);

        app()->setLocale($lang);

        toast(tr('language_updated'), 'success');
        return redirect()->back();
    }
}
