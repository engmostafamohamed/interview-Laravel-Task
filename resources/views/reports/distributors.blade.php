@extends('layouts.report')

@section('title', 'Top Distributors')

@section('content')
    <section class="report-box narrow-table" aria-labelledby="top-distributors-title">
        <h1 id="top-distributors-title" class="report-title">TOP 100 DISTRIBUTORS</h1>

        <div class="report-controls">
            <form class="filters" method="GET" action="{{ route('distributors.index') }}">
                <label for="search">Search</label>
                <input id="search" name="search" type="search" value="{{ $search }}" placeholder="Distributor name">

                <button class="filter-button" type="submit">Filter</button>
            </form>
        </div>

        <div class="table-wrap">
            <table aria-label="Top distributors">
                <thead>
                    <tr>
                        <th>Top</th>
                        <th>Distributor Name</th>
                        <th>Total Sales</th>
                        <th class="center">Transactions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($distributors as $distributor)
                        <tr>
                            <td>{{ $distributor->top_rank }}</td>
                            <td>{{ $distributor->name }}</td>
                            <td>${{ number_format((float) $distributor->total_sales, 2) }}</td>
                            <td class="center">
                                <a class="action-link" href="{{ route('transactions.index', ['distributor' => $distributor->name]) }}">View</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="center">No distributors found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table> 
        </div>

        @include('reports.partials.pagination', ['paginator' => $distributors, 'label' => 'Distributor pages'])
    </section>
@endsection
