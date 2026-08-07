@extends('layouts.report')

@section('title', 'Transaction Report')

@section('content')
    <section class="report-box" aria-labelledby="transaction-report-title">
        <h1 id="transaction-report-title" class="report-title">TRANSACTION REPORT</h1>

        <div class="report-controls">
            <form class="filters" method="GET" action="{{ route('transactions.index') }}">
                <label for="search">Search</label>
                <input id="search" name="search" type="search" value="{{ $filters['search'] }}" placeholder="Invoice, purchaser, distributor">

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
                            <td>
                                <a class="field-link" href="{{ route('invoice-items.index', ['invoice' => $transaction->invoice]) }}">{{ $transaction->invoice }}</a>
                            </td>
                            <td>{{ $transaction->purchaser }}</td>
                            <td>
                                <a class="field-link" href="{{ route('distributors.index', ['search' => $transaction->distributor]) }}">{{ $transaction->distributor }}</a>
                            </td>
                            <td>{{ $transaction->referred_distributors }}</td>
                            <td>{{ $transaction->order_date->format('n/j/Y') }}</td>
                            <td>{{ number_format((float) $transaction->order_total, 2) }}</td>
                            <td>{{ $transaction->percentage }}</td>
                            <td>{{ number_format((float) $transaction->commission, 2) }}</td>
                            <td class="center">
                                <a class="action-link" href="{{ route('transactions.items', $transaction) }}">View Items</a>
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

        @include('reports.partials.pagination', ['paginator' => $transactions, 'label' => 'Transaction pages'])
    </section>
@endsection
