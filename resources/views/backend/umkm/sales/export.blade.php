<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>{{ tr('umkm_sales_report') }}</title>
    <style>
        :root {
            --primary-50: #eff6ff;
            --primary-100: #dbeafe;
            --primary-200: #bfdbfe;
            --primary-300: #93c5fd;
            --primary-400: #60a5fa;
            --primary-500: #3b82f6;
            --primary-600: #2563eb;
            --primary-700: #1d4ed8;
            --primary-800: #1e40af;
            --primary-900: #1e3a8a;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-500: #6b7280;
            --gray-600: #4b5563;
            --gray-700: #374151;
            --gray-800: #1f2937;
            --gray-900: #111827;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 14px;
            color: var(--gray-800);
            background-color: white;
            margin: 30px;
            line-height: 1.5;
        }

        h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary-700);
            margin-bottom: 8px;
            text-align: center;
        }

        .subtitle {
            font-size: 16px;
            color: var(--gray-600);
            font-weight: 500;
            text-align: center;
            margin-bottom: 24px;
        }

        .summary {
            background: linear-gradient(135deg, var(--primary-50) 0%, var(--primary-100) 100%);
            border: 1px solid var(--primary-200);
            padding: 16px 20px;
            border-radius: 10px;
            margin-bottom: 24px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 12px;
        }

        .summary-item {
            display: flex;
            flex-direction: column;
        }

        .summary-label {
            font-size: 13px;
            color: var(--gray-600);
            margin-bottom: 4px;
        }

        .summary-value {
            font-size: 16px;
            font-weight: 600;
            color: var(--primary-700);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
            font-size: 13px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        thead {
            background: linear-gradient(to right, var(--primary-600), var(--primary-500));
            color: white;
        }

        thead th {
            font-weight: 600;
            text-align: left;
            padding: 12px 10px;
        }

        tbody td {
            border-bottom: 1px solid var(--gray-200);
            padding: 10px;
            vertical-align: top;
        }

        tr.odd {
            background-color: var(--primary-50);
        }

        tr.even {
            background-color: white;
        }

        tfoot {
            background-color: var(--primary-50);
        }

        tfoot td {
            font-weight: 700;
            border-top: 2px solid var(--primary-300);
            padding: 12px 10px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .no-data {
            color: var(--gray-500);
            font-style: italic;
        }

        .merged-cells {
            vertical-align: middle;
        }

        @media print {
            body {
                margin: 15px;
            }
        }
    </style>
</head>

<body>
    <h1>{{ tr('umkm_sales_report') }}</h1>
    <div class="subtitle">{{ tr('summary_detail_report') }}</div>

    <div class="summary">
        <div class="summary-grid">
            <div class="summary-item">
                <span class="summary-label">{{ tr('periods') }}</span>
                <span class="summary-value">
                    @if (!$date_start || !$date_end)
                        {{ tr('all_periods') }}
                    @else
                        {{ dateFormatter($date_start, 'd F Y') }} s/d {{ dateFormatter($date_end, 'd F Y') }}
                    @endif
                </span>
            </div>
            <div class="summary-item">
                <span class="summary-label">{{ tr('total_transactions') }}</span>
                <span class="summary-value">{{ $data->count() }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">{{ tr('total_revenue') }}</span>
                <span class="summary-value">{{ formatRupiah($data->sum('total'), '') }}</span>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" class="text-center">No</th>
                <th rowspan="2">{{ tr('transaction_code') }}</th>
                <th rowspan="2">{{ tr('transaction_date') }}</th>
                <th colspan="4" class="text-center">{{ tr('items') }}</th>
                <th rowspan="2" class="text-right">{{ tr('total') }}</th>
            </tr>
            <tr>
                <th>{{ tr('product') }}</th>
                <th class="text-center">{{ tr('qty') }}</th>
                <th class="text-right">{{ tr('price') }}</th>
                <th class="text-right">{{ tr('subtotal') }}</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @foreach ($data as $x => $sale)
                @php
                    $rowCount = max(1, $sale->items->count());
                    $isOdd = $x % 2 == 0;
                @endphp

                @foreach ($sale->items as $index => $item)
                    <tr class="{{ $isOdd ? 'odd' : 'even' }}">
                        @if ($index === 0)
                            <td rowspan="{{ $rowCount }}" class="text-center merged-cells">{{ $no++ }}
                            </td>
                            <td rowspan="{{ $rowCount }}" class="text-bold merged-cells">{{ $sale->code }}</td>
                            <td rowspan="{{ $rowCount }}" class="merged-cells">
                                {{ dateFormatter($sale->transaction_date, 'd F Y') }}
                            </td>
                        @endif

                        <td>{{ $item->umkmProduct->name ?? '-' }}</td>
                        <td class="text-center">{{ $item->quantity ?? '-' }}</td>
                        <td class="text-right">{{ formatRupiah($item->price, '') }}</td>
                        <td class="text-right">{{ formatRupiah($item->total, '') }}</td>

                        @if ($index === 0)
                            <td rowspan="{{ $rowCount }}" class="text-right text-bold  merged-cells">
                                {{ formatRupiah($sale->total, '') }}</td>
                        @endif
                    </tr>
                @endforeach

                @if ($sale->items->isEmpty())
                    <tr class="{{ $isOdd ? 'odd' : 'even' }}">
                        <td class="text-center">{{ $no++ }}</td>
                        <td class="text-bold">{{ $sale->code }}</td>
                        <td>{{ dateFormatter($sale->transaction_date, 'd F Y') }}</td>
                        <td colspan="4" class="text-center no-data">{{ tr('no_items') }}</td>
                        <td class="text-right text-bold">{{ formatRupiah($sale->total, '') }}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="7" class="text-right text-bold">{{ tr('grand_total') }}</td>
                <td class="text-right text-bold">{{ formatRupiah($data->sum('total'), '') }}</td>
            </tr>
        </tfoot>
    </table>


    <div style="margin-top: 24px; text-align:center; font-size:12px; color:var(--gray-500);">
        {{ tr('report_auto_generate_desc') }} {{ date('d/m/Y H:i') }}
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>

</html>
