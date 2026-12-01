@extends('layouts.app')

@section('title', 'Dashboard | Brew & Co.')

@section('content')

<div style="margin-bottom: 30px;">
    <p style="color:#8a938c;font-size:13px;margin-bottom:8px;">
        OVERVIEW / DASHBOARD
    </p>
    <h1 style="font-size:30px;font-weight:800;letter-spacing:-1px;">
        Dashboard
    </h1>
    <p style="color:#7b847d;margin-top:5px;">
        Welcome back, {{ auth()->user()->full_name ?? auth()->user()->username }}.
        Here's what's happening with your store today.
    </p>
</div>

{{-- Statistics --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:18px;margin-bottom:30px;">

    <div style="background:#fff;padding:23px;border-radius:13px;border:1px solid #eceeea;">
        <p style="font-size:13px;color:#7b847d;">Total Revenue</p>
        <h2 style="font-size:27px;font-weight:800;margin-top:12px;">
            ₱{{ number_format($totalRevenue, 2) }}
        </h2>
        <p style="font-size:12px;color:#8a938c;margin-top:8px;">All recorded sales</p>
    </div>

    <div style="background:#fff;padding:23px;border-radius:13px;border:1px solid #eceeea;">
        <p style="font-size:13px;color:#7b847d;">Total Transactions</p>
        <h2 style="font-size:27px;font-weight:800;margin-top:12px;">
            {{ number_format($totalSales) }}
        </h2>
        <p style="font-size:12px;color:#8a938c;margin-top:8px;">Recorded transactions</p>
    </div>

    <div style="background:#fff;padding:23px;border-radius:13px;border:1px solid #eceeea;">
        <p style="font-size:13px;color:#7b847d;">Products</p>
        <h2 style="font-size:27px;font-weight:800;margin-top:12px;">
            {{ number_format($totalProducts) }}
        </h2>
        <p style="font-size:12px;color:#8a938c;margin-top:8px;">Registered products</p>
    </div>

    <div style="background:#fff;padding:23px;border-radius:13px;border:1px solid #eceeea;">
        <p style="font-size:13px;color:#7b847d;">Customers</p>
        <h2 style="font-size:27px;font-weight:800;margin-top:12px;">
            {{ number_format($totalCustomers) }}
        </h2>
        <p style="font-size:12px;color:#8a938c;margin-top:8px;">Registered customers</p>
    </div>

</div>

{{-- Quick Actions and Inventory --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;margin-bottom:30px;">

    <div style="background:#26362f;color:white;padding:25px;border-radius:13px;">
        <p style="color:#bdc9c0;font-size:13px;">QUICK ACTION</p>
        <h2 style="font-size:21px;font-weight:700;margin:10px 0;">
            Ready for your next sale?
        </h2>
        <p style="font-size:13px;color:#bdc9c0;margin-bottom:20px;">
            Create a new transaction and automatically update your inventory.
        </p>
        <a href="{{ route('sales.create') }}"
           style="display:inline-block;background:#c6a879;color:#202b27;padding:11px 18px;border-radius:7px;text-decoration:none;font-weight:700;font-size:13px;">
            + Record New Sale
        </a>
    </div>

    <div style="background:#fff;padding:25px;border-radius:13px;border:1px solid #eceeea;">
        <p style="font-size:13px;color:#7b847d;">INVENTORY ALERT</p>

        <h2 style="font-size:32px;font-weight:800;margin:12px 0;">
            {{ $lowStock }}
        </h2>

        <p style="font-size:13px;color:#7b847d;margin-bottom:18px;">
            Products with 5 or fewer units remaining.
        </p>

        <a href="{{ route('products.index') }}"
           style="color:#526c5c;font-weight:700;font-size:13px;text-decoration:none;">
            Manage Inventory →
        </a>
    </div>

</div>

{{-- Recent Sales --}}
<div style="background:#fff;border:1px solid #eceeea;border-radius:13px;overflow:hidden;">

    <div style="padding:22px 24px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #eceeea;">
        <div>
            <h2 style="font-size:18px;font-weight:800;">Recent Transactions</h2>
            <p style="font-size:12px;color:#89928b;margin-top:4px;">
                Your latest recorded sales
            </p>
        </div>

        <a href="{{ route('sales.index') }}"
           style="font-size:13px;color:#526c5c;font-weight:700;text-decoration:none;">
            View All →
        </a>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;text-align:left;min-width:650px;">
            <thead style="background:#f7f8f6;">
                <tr>
                    <th style="padding:14px 22px;font-size:12px;color:#7b847d;">DATE</th>
                    <th style="padding:14px 22px;font-size:12px;color:#7b847d;">PRODUCT</th>
                    <th style="padding:14px 22px;font-size:12px;color:#7b847d;">CUSTOMER</th>
                    <th style="padding:14px 22px;font-size:12px;color:#7b847d;">QUANTITY</th>
                    <th style="padding:14px 22px;font-size:12px;color:#7b847d;">TOTAL</th>
                </tr>
            </thead>

            <tbody>
                @forelse($recentSales as $sale)
                    <tr style="border-top:1px solid #f0f1ee;">
                        <td style="padding:16px 22px;font-size:13px;">
                            {{ $sale->created_at->format('M d, Y') }}
                        </td>

                        <td style="padding:16px 22px;font-size:13px;font-weight:700;">
                            {{ $sale->product->name ?? 'Deleted Product' }}
                        </td>

                        <td style="padding:16px 22px;font-size:13px;">
                            {{ $sale->customer?->full_name ?? 'Walk-in Customer' }}
                        </td>

                        <td style="padding:16px 22px;font-size:13px;">
                            {{ $sale->quantity }}
                        </td>

                        <td style="padding:16px 22px;font-size:13px;font-weight:700;">
                            ₱{{ number_format($sale->total_price, 2) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:35px;text-align:center;color:#89928b;font-size:13px;">
                            No transactions yet. Your sales will appear here.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
