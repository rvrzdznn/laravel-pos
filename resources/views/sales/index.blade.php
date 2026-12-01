
@extends('layouts.app')

@section('title', 'Sales History')

@section('content')
    @php
        $totalRevenue = $sales->sum('total_price');
        $totalUnits = $sales->sum('quantity');
        $totalTransactions = $sales->count();
    @endphp

    <div style="margin-bottom: 28px;">
        <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap;">
            <div>
                <h1 style="font-size: 28px; color: #26362f; margin: 0 0 6px;">
                    Sales History
                </h1>
                <p style="font-size: 14px; color: #849087; margin: 0;">
                    Review and monitor all recorded transactions.
                </p>
            </div>

            <a href="{{ route('sales.create') }}"
               style="background: #263a30; color: white; padding: 12px 18px; border-radius: 8px; text-decoration: none; font-size: 13px; font-weight: 600;">
                + Record Sale
            </a>
        </div>
    </div>

    @if (session('success'))
        <div style="background: #eaf4ec; color: #34734a; padding: 14px 18px; border-radius: 9px; margin-bottom: 20px; font-size: 14px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Summary Cards --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(190px, 1fr)); gap: 16px; margin-bottom: 24px;">

        <div style="background: white; border: 1px solid #e9ebe6; border-radius: 12px; padding: 20px;">
            <p style="font-size: 12px; color: #849087; margin: 0 0 10px;">
                Total Transactions
            </p>
            <h2 style="font-size: 27px; color: #26362f; margin: 0;">
                {{ number_format($totalTransactions) }}
            </h2>
        </div>

        <div style="background: white; border: 1px solid #e9ebe6; border-radius: 12px; padding: 20px;">
            <p style="font-size: 12px; color: #849087; margin: 0 0 10px;">
                Total Revenue
            </p>
            <h2 style="font-size: 27px; color: #26362f; margin: 0;">
                ₱{{ number_format($totalRevenue, 2) }}
            </h2>
        </div>

        <div style="background: white; border: 1px solid #e9ebe6; border-radius: 12px; padding: 20px;">
            <p style="font-size: 12px; color: #849087; margin: 0 0 10px;">
                Units Sold
            </p>
            <h2 style="font-size: 27px; color: #26362f; margin: 0;">
                {{ number_format($totalUnits) }}
            </h2>
        </div>
    </div>

    {{-- Sales Table --}}
    <div style="background: white; border: 1px solid #e9ebe6; border-radius: 14px; overflow: hidden;">

        <div style="padding: 20px 24px; border-bottom: 1px solid #edf0eb;">
            <h2 style="font-size: 16px; color: #26362f; margin: 0;">
                Transaction Records
            </h2>
            <p style="font-size: 12px; color: #849087; margin: 5px 0 0;">
                Complete list of sales recorded in the system.
            </p>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left; min-width: 750px;">
                <thead>
                    <tr style="background: #fafbf9; color: #849087; font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                        <th style="padding: 15px 20px;">Date</th>
                        <th style="padding: 15px 20px;">Product</th>
                        <th style="padding: 15px 20px;">Customer</th>
                        <th style="padding: 15px 20px;">Staff</th>
                        <th style="padding: 15px 20px;">Quantity</th>
                        <th style="padding: 15px 20px;">Total</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($sales as $sale)
                        <tr style="border-top: 1px solid #edf0eb; color: #35443b; font-size: 13px;">

                            <td style="padding: 16px 20px; white-space: nowrap;">
                                <div style="font-weight: 600; color: #35443b;">
                                    {{ $sale->created_at->format('M d, Y') }}
                                </div>
                                <div style="font-size: 11px; color: #849087; margin-top: 4px;">
                                    {{ $sale->created_at->format('h:i A') }}
                                </div>
                            </td>

                            <td style="padding: 16px 20px; font-weight: 600;">
                                {{ $sale->product?->name ?? 'Deleted Product' }}
                            </td>

                            <td style="padding: 16px 20px;">
                                {{ $sale->customer?->full_name ?? 'Walk-in Customer' }}
                            </td>

                            <td style="padding: 16px 20px;">
                                {{ $sale->staff?->full_name ?? 'N/A' }}
                            </td>

                            <td style="padding: 16px 20px;">
                                <span style="background: #f1f4ef; color: #526e5c; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 700;">
                                    {{ $sale->quantity }} units
                                </span>
                            </td>

                            <td style="padding: 16px 20px; font-weight: 700; color: #26362f; white-space: nowrap;">
                                ₱{{ number_format($sale->total_price, 2) }}
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 45px 20px; text-align: center;">
                                <div style="font-size: 15px; font-weight: 600; color: #526158;">
                                    No sales recorded yet.
                                </div>
                                <p style="font-size: 12px; color: #849087; margin: 7px 0 0;">
                                    Your completed transactions will appear here.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
