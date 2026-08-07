<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Reports')</title>
    <style>
        :root {
            --blue: #4f97cf;
            --blue-dark: #367fb6;
            --row: #d9e4f2;
            --row-alt: #c6d6ea;
            --green: #9aba86;
            --border: #ffffff;
            --text: #172033;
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

        .section-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 28px;
        }

        .section-nav a,
        .action-link,
        .pagination a,
        .pagination span {
            border: 2px solid var(--green);
            background: #fff;
            color: #111;
            text-decoration: none;
        }

        .section-nav a {
            padding: 10px 16px;
            font-weight: 700;
        }

        .section-nav a.active,
        .section-nav a:hover {
            background: var(--blue);
            border-color: var(--blue);
            color: #fff;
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
            min-width: 360px;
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

        .filters,
        .search {
            display: flex;
            flex-wrap: wrap;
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

        .filters input[type="search"] {
            width: min(360px, 100%);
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

        .filter-button:hover {
            background: var(--blue-dark);
        }

        .summary {
            display: grid;
            gap: 10px;
            justify-items: end;
            min-width: 240px;
        }

        .commission-total {
            font-size: 17px;
            font-weight: 800;
            text-align: right;
            line-height: 1.15;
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

        .center {
            text-align: center;
        }

        .action-link {
            display: inline-flex;
            align-items: center;
            min-height: 28px;
            padding: 3px 8px;
            font-weight: 700;
            white-space: nowrap;
        }

        .field-link {
            color: #102f55;
            text-decoration: underline;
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
            margin-left: -2px;
            padding: 0 9px;
        }

        .pagination .wide {
            min-width: 74px;
        }

        .narrow-table {
            width: min(520px, 100%);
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
        }
    </style>
</head>
<body>
    <main class="page">
        <nav class="section-nav" aria-label="Report sections">
            <a class="{{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">Transaction Report</a>
            <a class="{{ request()->routeIs('invoice-items.*') ? 'active' : '' }}" href="{{ route('invoice-items.index') }}">Invoice Items</a>
            <a class="{{ request()->routeIs('distributors.*') ? 'active' : '' }}" href="{{ route('distributors.index') }}">Top Distributors</a>
        </nav>

        @yield('content')
    </main>
</body>
</html>
