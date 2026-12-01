
@extends('layouts.app')

@section('title', 'Customers | Brew & Co.')

@section('content')

<style>
    .customer-card {
        background: #fff;
        border: 1px solid #e9ece8;
        border-radius: 13px;
        overflow: hidden;
    }

    .customer-btn {
        display: inline-block;
        padding: 9px 14px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .customer-input {
        width: 100%;
        border: 1px solid #e5e9e4;
        border-radius: 8px;
        padding: 11px 14px;
        font-size: 13px;
        outline: none;
    }

    .customer-input:focus {
        border-color: #718b78;
        box-shadow: 0 0 0 3px rgba(113,139,120,.12);
    }

    .customer-avatar {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #e9eee8;
        color: #405849;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 800;
        flex-shrink: 0;
    }
</style>

<div style="margin-bottom:30px;">
    <p style="font-size:12px;color:#8a938c;letter-spacing:1px;margin-bottom:8px;">
        MANAGEMENT / CUSTOMERS
    </p>

    <div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;">
        <div>
            <h1 style="font-size:30px;font-weight:800;letter-spacing:-1px;">
                Customers
            </h1>
            <p style="color:#89928b;font-size:13px;margin-top:5px;">
                Manage your customer database and contact information.
            </p>
        </div>

        <a href="{{ route('customers.create') }}"
           class="customer-btn"
           style="background:#26362f;color:#fff;padding:12px 19px;font-size:13px;">
            + Add New Customer
        </a>
    </div>
</div>

@if(session('success'))
    <div style="background:#edf6ef;color:#315b3d;padding:14px 17px;border-radius:9px;margin-bottom:20px;font-size:13px;">
        ✓ {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div style="background:#fff0ed;color:#a33d30;padding:14px 17px;border-radius:9px;margin-bottom:20px;font-size:13px;">
        {{ session('error') }}
    </div>
@endif

{{-- Summary --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(190px,1fr));gap:15px;margin-bottom:24px;">
    <div class="customer-card" style="padding:20px;">
        <p style="font-size:12px;color:#89928b;">Total Customers</p>
        <h2 style="font-size:27px;font-weight:800;margin-top:8px;">
            {{ $customers->count() }}
        </h2>
    </div>

    <div class="customer-card" style="padding:20px;">
        <p style="font-size:12px;color:#89928b;">With Email Addresses</p>
        <h2 style="font-size:27px;font-weight:800;margin-top:8px;">
            {{ $customers->whereNotNull('email')->count() }}
        </h2>
    </div>

    <div class="customer-card" style="padding:20px;">
        <p style="font-size:12px;color:#89928b;">With Phone Numbers</p>
        <h2 style="font-size:27px;font-weight:800;margin-top:8px;">
            {{ $customers->whereNotNull('phone')->count() }}
        </h2>
    </div>
</div>

{{-- Customer Table --}}
<div class="customer-card">

    <div style="padding:20px 22px;border-bottom:1px solid #eef0ec;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;">
            <div>
                <h2 style="font-size:17px;font-weight:800;">Customer Directory</h2>
                <p style="font-size:12px;color:#89928b;margin-top:4px;">
                    All registered customers
                </p>
            </div>

            <input
                id="customerSearch"
                type="text"
                placeholder="Search customers..."
                class="customer-input"
                style="max-width:260px;"
            >
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;text-align:left;min-width:650px;">
            <thead style="background:#f7f8f6;">
                <tr>
                    <th style="padding:15px 22px;font-size:11px;color:#7b847d;">CUSTOMER</th>
                    <th style="padding:15px 22px;font-size:11px;color:#7b847d;">EMAIL</th>
                    <th style="padding:15px 22px;font-size:11px;color:#7b847d;">PHONE</th>
                    <th style="padding:15px 22px;font-size:11px;color:#7b847d;">CUSTOMER ID</th>
                    <th style="padding:15px 22px;font-size:11px;color:#7b847d;">ACTION</th>
                </tr>
            </thead>

            <tbody id="customerTable">
                @forelse($customers as $customer)
                    <tr class="customer-row" style="border-top:1px solid #eef0ec;">

                        <td style="padding:14px 22px;">
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div class="customer-avatar">
                                    {{ collect(explode(' ', trim($customer->full_name)))->filter()->take(2)->map(fn($part) => strtoupper(substr($part, 0, 1)))->join('') }}
                                </div>

                                <div>
                                    <p class="customer-name" style="font-size:13px;font-weight:700;">
                                        {{ $customer->full_name }}
                                    </p>
                                    <p style="font-size:11px;color:#89928b;margin-top:4px;">
                                        Registered customer
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td class="customer-email" style="padding:14px 22px;font-size:13px;color:#58645c;">
                            {{ $customer->email ?: 'Not provided' }}
                        </td>

                        <td class="customer-phone" style="padding:14px 22px;font-size:13px;color:#58645c;">
                            {{ $customer->phone ?: 'Not provided' }}
                        </td>

                        <td style="padding:14px 22px;font-size:12px;color:#89928b;">
                            #{{ $customer->id }}
                        </td>

                        <td style="padding:14px 22px;">
                            <a href="{{ route('customers.edit', $customer->id) }}"
                               class="customer-btn"
                               style="background:#edf1ed;color:#405849;">
                                Edit
                            </a>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:45px;text-align:center;color:#89928b;font-size:13px;">
                            No customers found. Add your first customer to get started.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="noCustomerResults" style="display:none;padding:30px;text-align:center;color:#89928b;font-size:13px;">
        No matching customers found.
    </div>

    <div style="padding:15px 22px;border-top:1px solid #eef0ec;font-size:12px;color:#89928b;">
        Showing {{ $customers->count() }} customer(s)
    </div>
</div>

<script>
    document.getElementById('customerSearch').addEventListener('input', function () {
        const search = this.value.toLowerCase();
        const rows = document.querySelectorAll('.customer-row');
        let visible = 0;

        rows.forEach(row => {
            const text = [
                row.querySelector('.customer-name')?.textContent,
                row.querySelector('.customer-email')?.textContent,
                row.querySelector('.customer-phone')?.textContent
            ].join(' ').toLowerCase();

            const match = text.includes(search);
            row.style.display = match ? '' : 'none';

            if (match) visible++;
        });

        document.getElementById('noCustomerResults').style.display =
            visible === 0 && rows.length > 0 ? 'block' : 'none';
    });
</script>

@endsection
