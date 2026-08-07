<?php

namespace App\Http\Controllers;

use App\Models\Distributor;
use App\Models\TransactionItem;
use App\Models\TransactionReport;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function transactions(Request $request): View
    {
        $transactions = TransactionReport::query()
            ->with('items')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->toString();

                $query->where(function ($query) use ($search): void {
                    $query->where('invoice', 'like', "%{$search}%")
                        ->orWhere('purchaser', 'like', "%{$search}%")
                        ->orWhere('distributor', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('invoice'), fn ($query) => $query->where('invoice', $request->string('invoice')))
            ->when($request->filled('distributor'), fn ($query) => $query->where('distributor', $request->string('distributor')))
            ->when($request->filled('date_from'), function ($query) use ($request): void {
                $query->whereDate('order_date', '>=', $request->date('date_from'));
            })
            ->when($request->filled('date_to'), function ($query) use ($request): void {
                $query->whereDate('order_date', '<=', $request->date('date_to'));
            })
            ->latest('order_date')
            ->paginate(10)
            ->withQueryString();

        return view('reports.transactions', [
            'transactions' => $transactions,
            'totalCommission' => TransactionReport::sum('commission'),
            'filters' => [
                'distributor' => $request->string('distributor')->toString(),
                'date_from' => $request->string('date_from')->toString(),
                'date_to' => $request->string('date_to')->toString(),
                'search' => $request->string('search')->toString(),
            ],
        ]);
    }

    public function invoiceItems(Request $request): View
    {
        $invoiceItems = TransactionItem::query()
            ->with('transactionReport')
            ->when($request->filled('transaction_report_id'), function ($query) use ($request): void {
                $query->where('transaction_report_id', $request->integer('transaction_report_id'));
            })
            ->when($request->filled('invoice'), function ($query) use ($request): void {
                $query->whereHas('transactionReport', function ($query) use ($request): void {
                    $query->where('invoice', $request->string('invoice'));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('reports.invoice-items', [
            'invoiceItems' => $invoiceItems,
            'invoice' => $request->string('invoice')->toString(),
        ]);
    }

    public function transactionItems(TransactionReport $transactionReport): View
    {
        $invoiceItems = TransactionItem::query()
            ->with('transactionReport')
            ->where('transaction_report_id', $transactionReport->id)
            ->paginate(10);

        return view('reports.invoice-items', [
            'invoiceItems' => $invoiceItems,
            'invoice' => $transactionReport->invoice,
        ]);
    }

    public function distributors(Request $request): View
    {
        $distributors = Distributor::query()
            ->when($request->filled('search'), function ($query) use ($request): void {
                $query->where('name', 'like', '%'.$request->string('search').'%');
            })
            ->orderBy('top_rank')
            ->orderByDesc('total_sales')
            ->paginate(10)
            ->withQueryString();

        return view('reports.distributors', [
            'distributors' => $distributors,
            'search' => $request->string('search')->toString(),
        ]);
    }
}
