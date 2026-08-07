@extends('layouts.report')

@section('title', 'Invoice Items')

@section('content')
    <section class="report-box" aria-labelledby="invoice-items-title">
        <h1 id="invoice-items-title" class="report-title">INVOICE ITEMS</h1>

        <div class="report-controls">
            <form class="filters" method="GET" action="{{ route('invoice-items.index') }}">
                <label for="invoice">Invoice</label>
                <input id="invoice" name="invoice" type="search" value="{{ $invoice }}" placeholder="ABC1234">

                <button class="filter-button" type="submit">Filter</button>
            </form>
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
                        <th class="center">Transaction</th>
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
                            <td class="center">
                                @if ($item->transactionReport)
                                    <a class="action-link" href="{{ route('transactions.index', ['invoice' => $item->transactionReport->invoice]) }}">View Invoice</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="center">No invoice items found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @include('reports.partials.pagination', ['paginator' => $invoiceItems, 'label' => 'Invoice item pages'])
    </section>
@endsection
