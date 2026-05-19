<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>{{ tr('ticket_sales_report') }}</title>
    <style>
        /* Reset dan variabel warna tema biru soft - Optimized for PDF */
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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'DejaVu Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            color: var(--gray-800);
            background-color: white;
            margin: 20px;
            line-height: 1.4;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--primary-200);
        }

        h1 {
            font-size: 20px;
            font-weight: 700;
            color: var(--primary-700);
            margin-bottom: 6px;
            text-transform: uppercase;
        }

        .subtitle {
            font-size: 14px;
            color: var(--gray-600);
            font-weight: 500;
        }

        .summary {
            background: linear-gradient(135deg, var(--primary-50) 0%, var(--primary-100) 100%);
            border: 1px solid var(--primary-200);
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(59, 130, 246, 0.1);
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 10px;
        }

        .summary-item {
            display: flex;
            flex-direction: column;
        }

        .summary-label {
            font-size: 11px;
            color: var(--gray-600);
            margin-bottom: 3px;
        }

        .summary-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--primary-700);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
            font-size: 11px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border-radius: 6px;
            overflow: hidden;
            page-break-inside: auto;
        }

        thead {
            background: linear-gradient(to right, var(--primary-600), var(--primary-500));
            color: white;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        thead th {
            font-weight: 600;
            text-align: left;
            padding: 10px 8px;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 11px;
        }

        thead th:last-child {
            border-right: none;
        }

        tbody td {
            border-bottom: 1px solid var(--gray-200);
            padding: 8px;
            vertical-align: top;
            page-break-inside: avoid;
            page-break-after: auto;
        }

        tbody tr:nth-child(even) td {
            background-color: var(--gray-50);
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        tfoot {
            background-color: var(--primary-50);
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        tfoot td {
            font-weight: 700;
            border-top: 2px solid var(--primary-300);
            padding: 10px 8px;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: 600;
        }

        .no-data {
            color: var(--gray-500);
            font-style: italic;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 10px;
            color: var(--gray-500);
            padding-top: 12px;
            border-top: 1px solid var(--gray-200);
        }

        /* Optimasi untuk PDF/Print */
        @media print {
            body {
                margin: 15px;
                font-size: 11px;
            }

            .header {
                margin-bottom: 15px;
            }

            h1 {
                font-size: 18px;
            }

            .subtitle {
                font-size: 13px;
            }

            .summary {
                box-shadow: none;
                margin-bottom: 15px;
                padding: 12px 15px;
            }

            table {
                box-shadow: none;
                font-size: 10px;
            }

            thead th,
            tbody td,
            tfoot td {
                padding: 6px 5px;
            }

            .footer {
                margin-top: 15px;
                font-size: 9px;
            }

            /* Avoid page breaks inside important elements */
            tr {
                page-break-inside: avoid;
            }

            thead {
                display: table-header-group;
            }

            tfoot {
                display: table-footer-group;
            }
        }

        /* Additional PDF optimizations */
        .page-break {
            page-break-before: always;
        }

        .no-break {
            page-break-inside: avoid;
        }
    </style>
</head>

<body>
    <div class="header no-break">
        <h1>{{ tr('ticket_sales_report') }}</h1>
        <div class="subtitle">{{ tr('summary_detail_report') }}</div>
    </div>

    <div class="summary no-break">
        <div class="summary-grid">
            <div class="summary-item">
                <span class="summary-label">{{ tr('periods') }}</span>
                <span class="summary-value">
                    @if (!$date_start || !$date_end)
                        {{ tr('all_periods') }}
                    @else
                        {{ \Carbon\Carbon::parse($date_start)->format('d/m/Y') }} s/d
                        {{ \Carbon\Carbon::parse($date_end)->format('d/m/Y') }}
                    @endif
                </span>
            </div>
            <div class="summary-item">
                <span class="summary-label">{{ tr('total_transactions') }}</span>
                <span class="summary-value">{{ $data->count() }}</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">{{ tr('total_tickets_sold') }}</span>
                <span class="summary-value">
                    {{ $data->sum(function ($sale) {return $sale->items->sum('quantity');}) }}
                </span>
            </div>
            <div class="summary-item">
                <span class="summary-label">{{ tr('total_revenue') }}</span>
                <span class="summary-value">{{ formatRupiah($data->sum('total')) }}</span>
            </div>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th rowspan="2" class="text-center" style="width: 5%;">No</th>
                <th rowspan="2" style="width: 15%;">{{ tr('transaction_code') }}</th>
                <th rowspan="2" style="width: 12%;">{{ tr('date') }}</th>
                <th colspan="4" class="text-center" style="width: 48%;">{{ tr('items') }}</th>
                <th rowspan="2" class="text-right" style="width: 15%;">{{ tr('total') }}</th>
            </tr>
            <tr>
                <th style="width: 25%;">{{ tr('ticket') }}</th>
                <th class="text-center" style="width: 8%;">{{ tr('qty') }}</th>
                <th class="text-right" style="width: 15%;">{{ tr('price') }}</th>
                <th class="text-right" style="width: 15%;">{{ tr('subtotal') }}</th>
            </tr>
        </thead>
        <tbody>
            @php
                $no = 1;
                $totalTickets = 0;
            @endphp

            @foreach ($data as $ticket)
                @php
                    $rowCount = max(1, $ticket->items->count());
                    $ticketQuantity = $ticket->items->sum('quantity');
                    $totalTickets += $ticketQuantity;
                @endphp

                @foreach ($ticket->items as $index => $item)
                    <tr class="no-break">
                        @if ($index === 0)
                            <td rowspan="{{ $rowCount }}" class="text-center">{{ $no++ }}</td>
                            <td rowspan="{{ $rowCount }}" class="text-bold">{{ $ticket->code }}</td>
                            <td rowspan="{{ $rowCount }}">{{ dateFormatter($ticket->created_at) }}</td>
                        @endif

                        <td>{{ $item->ticket->name ?? '-' }}</td>
                        <td class="text-center">{{ $item->quantity ?? '-' }}</td>
                        <td class="text-right">{{ formatRupiah($item->price) }}</td>
                        <td class="text-right">{{ formatRupiah($item->total) }}</td>

                        @if ($index === 0)
                            <td rowspan="{{ $rowCount }}" class="text-right text-bold">
                                {{ formatRupiah($ticket->total) }}
                            </td>
                        @endif
                    </tr>
                @endforeach

                @if ($ticket->items->isEmpty())
                    <tr class="no-break">
                        <td class="text-center">{{ $no++ }}</td>
                        <td class="text-bold">{{ $ticket->code }}</td>
                        <td>{{ dateFormatter($ticket->created_at) }}</td>
                        <td colspan="4" class="text-center no-data">{{ tr('no_items') }}</td>
                        <td class="text-right text-bold">{{ formatRupiah($ticket->total) }}</td>
                    </tr>
                @endif
            @endforeach
        </tbody>
        <tfoot>
            <tr class="no-break">
                <td colspan="4" class="text-right text-bold">{{ tr('grand_total') }}</td>
                <td class="text-center text-bold">{{ $totalTickets }}</td>
                <td colspan="2"></td>
                <td class="text-right text-bold">{{ formatRupiah($data->sum('total')) }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="footer no-break">
        {{ tr('report_auto_generate_desc') }} {{ date('d/m/Y H:i') }}
    </div>
</body>

</html>
