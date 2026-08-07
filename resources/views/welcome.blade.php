<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaction Report</title>
    <style>
        :root {
            --blue: #4f97cf;
            --blue-dark: #367fb6;
            --row: #d9e4f2;
            --row-alt: #c6d6ea;
            --green: #9aba86;
            --border: #ffffff;
            --text: #172033;
            --muted: #5c6675;
            --page: #f7fafc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--page);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
        }

        button,
        input {
            font: inherit;
        }

        .page {
            width: min(1180px, calc(100% - 32px));
            margin: 32px auto;
        }

        .report-box {
            position: relative;
            border: 2px solid var(--green);
            background: #fff;
            padding: 58px 48px 34px;
            margin-bottom: 32px;
        }

        .report-title {
            position: absolute;
            top: -20px;
            left: 12px;
            min-width: 448px;
            border: 2px solid var(--green);
            background: #fff;
            padding: 12px 24px;
            text-align: center;
            font-size: 20px;
            font-weight: 700;
            line-height: 1;
        }

        .report-controls {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 28px;
            align-items: start;
            margin-bottom: 18px;
        }

        .filters {
            display: grid;
            grid-template-columns: 76px minmax(260px, 360px) auto auto auto;
            gap: 10px;
            align-items: center;
        }

        .filters label,
        .search label {
            font-weight: 700;
            white-space: nowrap;
        }

        .filters input,
        .search input {
            height: 34px;
            border: 2px solid #b8d0a9;
            padding: 6px 10px;
            background: #fff;
        }

        .filters input::placeholder {
            color: #b8b8b8;
            font-style: italic;
        }

        .filter-button {
            height: 34px;
            min-width: 96px;
            border: 0;
            background: var(--blue);
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        .filter-button:hover,
        .link-button:hover {
            background: var(--blue-dark);
        }

        .summary {
            display: grid;
            gap: 10px;
            justify-items: end;
            min-width: 280px;
        }

        .commission-total {
            font-size: 17px;
            font-weight: 800;
            text-align: right;
            line-height: 1.15;
        }

        .search {
            display: grid;
            grid-template-columns: auto 180px;
            gap: 10px;
            align-items: center;
        }

        .table-wrap {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        th,
        td {
            border: 2px solid var(--border);
            padding: 8px 10px;
            text-align: left;
            vertical-align: middle;
        }

        th {
            background: var(--blue);
            color: #fff;
            font-weight: 700;
        }

        tbody tr:nth-child(odd) td {
            background: var(--row-alt);
        }

        tbody tr:nth-child(even) td {
            background: var(--row);
        }

        .number {
            text-align: right;
        }

        .center {
            text-align: center;
        }

        .link-button {
            border: 0;
            background: transparent;
            color: #102f55;
            text-decoration: underline;
            cursor: pointer;
            padding: 0;
            font-weight: 700;
        }

        .pagination {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-top: 8px;
        }

        .pagination a,
        .pagination span {
            min-width: 30px;
            height: 32px;
            display: inline-grid;
            place-items: center;
            border: 2px solid var(--green);
            background: #fff;
            color: #111;
            text-decoration: none;
            margin-left: -2px;
            padding: 0 9px;
        }

        .pagination .wide {
            min-width: 74px;
        }

        .invoice-panel {
            width: min(820px, 100%);
            border: 2px solid var(--green);
            background: #fff;
            padding: 18px 22px 22px;
            margin: 0 auto 32px 12px;
        }

        .invoice-panel[hidden] {
            display: none;
        }

        .invoice-head {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            margin-bottom: 12px;
            font-size: 16px;
            font-weight: 800;
        }

        .close-button {
            width: 22px;
            height: 22px;
            display: inline-grid;
            place-items: center;
            border: 2px solid var(--green);
            background: #fff;
            color: #4e6d3c;
            line-height: 1;
            cursor: pointer;
        }

        .distributors {
            width: min(420px, 100%);
            margin-left: 0;
        }

        .distributors h2 {
            margin: 0 0 12px;
            font-size: 28px;
            line-height: 1.15;
        }

        .distributors table {
            table-layout: auto;
        }

        .distributors th:first-child,
        .distributors td:first-child {
            width: 70px;
            text-align: center;
        }

        @media (max-width: 900px) {
            .report-box {
                padding: 54px 18px 24px;
            }

            .report-title {
                min-width: 0;
                width: min(420px, calc(100% - 24px));
                font-size: 18px;
            }

            .report-controls {
                grid-template-columns: 1fr;
            }

            .summary {
                justify-items: start;
                min-width: 0;
            }

            .commission-total {
                text-align: left;
            }

            .filters {
                grid-template-columns: 1fr;
            }

            .search {
                grid-template-columns: 1fr;
                width: 100%;
            }

            .search input,
            .filters input {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <main class="page">
        <section class="report-box" aria-labelledby="transaction-report-title">
            <h1 id="transaction-report-title" class="report-title">TRANSACTION REPORT</h1>

            <div class="report-controls">
                <form class="filters" method="GET" action="{{ route('reports.index') }}">
                    <label for="distributor">Distributor</label>
                    <input id="distributor" name="distributor" type="search" value="{{ $filters['distributor'] }}" placeholder="Search by ID, Username, First Name, Last Name">

                    <label for="date-from">Date From</label>
                    <input id="date-from" name="date_from" type="date" value="{{ $filters['date_from'] }}">

                    <label for="date-to">To</label>
                    <input id="date-to" name="date_to" type="date" value="{{ $filters['date_to'] }}">

                    <button class="filter-button" type="submit">Filter</button>
                </form>

                <div class="summary">
                    <div class="commission-total">
                        TOTAL COMMISSION:<br>
                        ${{ number_format($totalCommission, 2) }}
                    </div>

                    <form class="search" method="GET" action="{{ route('reports.index') }}">
                        <label for="report-search">Search:</label>
                        <input id="report-search" name="distributor" type="search" value="{{ $filters['distributor'] }}">
                    </form>
                </div>
            </div>

            <div class="table-wrap">
                <table aria-label="Transaction report">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Purchaser</th>
                            <th>Distributor</th>
                            <th>Referred Distributors</th>
                            <th>Order Date</th>
                            <th>Order Total</th>
                            <th>Percentage</th>
                            <th>Commission</th>
                                <th class="center">Items</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->invoice }}</td>
                                <td>{{ $transaction->purchaser }}</td>
                                <td>{{ $transaction->distributor }}</td>
                                <td>{{ $transaction->referred_distributors }}</td>
                                <td>{{ $transaction->order_date->format('n/j/Y') }}</td>
                                <td>{{ number_format((float) $transaction->order_total, 2) }}</td>
                                <td>{{ $transaction->percentage }}</td>
                                <td>{{ number_format((float) $transaction->commission, 2) }}</td>
                                <td class="center">
                                    <a class="link-button" href="#invoice-items">View Items</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="center">No transactions found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <nav class="pagination" aria-label="Transaction pages">
                @if ($transactions->onFirstPage())
                    <span class="wide">Previous</span>
                @else
                    <a class="wide" href="{{ $transactions->previousPageUrl() }}">Previous</a>
                @endif

                @for ($page = 1; $page <= $transactions->lastPage(); $page++)
                    @if ($page === $transactions->currentPage())
                        <span>{{ $page }}</span>
                    @else
                        <a href="{{ $transactions->url($page) }}">{{ $page }}</a>
                    @endif
                @endfor

                @if ($transactions->hasMorePages())
                    <a class="wide" href="{{ $transactions->nextPageUrl() }}">Next</a>
                @else
                    <span class="wide">Next</span>
                @endif
            </nav>
        </section>

        <section id="invoice-items" class="invoice-panel" aria-labelledby="invoice-title">
            <div class="invoice-head">
                <h2 id="invoice-title">Invoice Items</h2>
            </div>

            <div class="table-wrap">
                <table aria-label="Invoice item details">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>SKU</th>
                            <th>Product Name</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($invoiceItems as $item)
                            <tr>
                                <td>{{ $item->transactionReport?->invoice }}</td>
                                <td>{{ $item->sku }}</td>
                                <td>{{ $item->product_name }}</td>
                                <td>${{ number_format((float) $item->price, 2) }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format((float) $item->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="center">No invoice items found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <nav class="pagination" aria-label="Invoice item pages">
                @if ($invoiceItems->onFirstPage())
                    <span class="wide">Previous</span>
                @else
                    <a class="wide" href="{{ $invoiceItems->previousPageUrl() }}">Previous</a>
                @endif

                @for ($page = 1; $page <= $invoiceItems->lastPage(); $page++)
                    @if ($page === $invoiceItems->currentPage())
                        <span>{{ $page }}</span>
                    @else
                        <a href="{{ $invoiceItems->url($page) }}">{{ $page }}</a>
                    @endif
                @endfor

                @if ($invoiceItems->hasMorePages())
                    <a class="wide" href="{{ $invoiceItems->nextPageUrl() }}">Next</a>
                @else
                    <span class="wide">Next</span>
                @endif
            </nav>
        </section>

        <section class="distributors" aria-labelledby="top-distributors-title">
            <h2 id="top-distributors-title">Top 100 Distributors</h2>

            <div class="table-wrap">
                <table aria-label="Top distributors">
                    <thead>
                        <tr>
                            <th>Top</th>
                            <th>Distributor Name</th>
                            <th>Total Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($distributors as $distributor)
                            <tr>
                                <td>{{ $distributor->top_rank }}</td>
                                <td>{{ $distributor->name }}</td>
                                <td>${{ number_format((float) $distributor->total_sales, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="center">No distributors found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <nav class="pagination" aria-label="Distributor pages">
                @if ($distributors->onFirstPage())
                    <span class="wide">Previous</span>
                @else
                    <a class="wide" href="{{ $distributors->previousPageUrl() }}">Previous</a>
                @endif

                @for ($page = 1; $page <= $distributors->lastPage(); $page++)
                    @if ($page === $distributors->currentPage())
                        <span>{{ $page }}</span>
                    @else
                        <a href="{{ $distributors->url($page) }}">{{ $page }}</a>
                    @endif
                @endfor

                @if ($distributors->hasMorePages())
                    <a class="wide" href="{{ $distributors->nextPageUrl() }}">Next</a>
                @else
                    <span class="wide">Next</span>
                @endif
            </nav>
        </section>
    </main>

</body>
</html>
