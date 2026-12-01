@extends('layouts.app')

@section('title', 'Products | Brew & Co.')

@section('content')

<style>
    .product-card {
        background: #fff;
        border: 1px solid #e9ece8;
        border-radius: 13px;
        overflow: hidden;
        transition: .2s ease;
    }

    .product-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(30,45,36,.07);
    }

    .product-btn {
        display: inline-block;
        padding: 9px 14px;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .product-input {
        width: 100%;
        border: 1px solid #e5e9e4;
        border-radius: 8px;
        padding: 11px 14px;
        font-size: 13px;
        outline: none;
    }

    .product-input:focus {
        border-color: #718b78;
        box-shadow: 0 0 0 3px rgba(113,139,120,.12);
    }
</style>

<div style="margin-bottom:30px;">
    <p style="font-size:12px;color:#8a938c;letter-spacing:1px;margin-bottom:8px;">
        MANAGEMENT / INVENTORY
    </p>

    <div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;">
        <div>
            <h1 style="font-size:30px;font-weight:800;letter-spacing:-1px;">Products</h1>
            <p style="color:#89928b;font-size:13px;margin-top:5px;">
                Manage your café's products, pricing, and inventory.
            </p>
        </div>

        <a href="{{ route('products.create') }}"
           class="product-btn"
           style="background:#26362f;color:#fff;padding:12px 19px;font-size:13px;">
            + Add New Product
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

@if($errors->any())
    <div style="background:#fff0ed;color:#a33d30;padding:14px 17px;border-radius:9px;margin-bottom:20px;font-size:13px;">
        Please check the form for errors.
    </div>
@endif

{{-- Summary Cards --}}
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:15px;margin-bottom:24px;">

    <div class="product-card" style="padding:20px;">
        <p style="font-size:12px;color:#89928b;">Total Products</p>
        <h2 style="font-size:27px;font-weight:800;margin-top:8px;">
            {{ $products->count() }}
        </h2>
    </div>

    <div class="product-card" style="padding:20px;">
        <p style="font-size:12px;color:#89928b;">Total Units in Stock</p>
        <h2 style="font-size:27px;font-weight:800;margin-top:8px;">
            {{ $products->sum('stock_quantity') }}
        </h2>
    </div>

    <div class="product-card" style="padding:20px;">
        <p style="font-size:12px;color:#89928b;">Low Stock Items</p>
        <h2 style="font-size:27px;font-weight:800;margin-top:8px;color:#b77935;">
            {{ $products->where('stock_quantity', '<=', 5)->count() }}
        </h2>
    </div>

</div>

{{-- Search and Catalog --}}
<div class="product-card">

    <div style="padding:20px 22px;border-bottom:1px solid #eef0ec;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;">
            <div>
                <h2 style="font-size:17px;font-weight:800;">Product Catalog</h2>
                <p style="font-size:12px;color:#89928b;margin-top:4px;">
                    Your registered inventory items
                </p>
            </div>

            <input
                id="productSearch"
                type="text"
                placeholder="Search products..."
                class="product-input"
                style="max-width:260px;"
            >
        </div>
    </div>

    <div style="overflow-x:auto;">
        <table style="width:100%;border-collapse:collapse;text-align:left;min-width:650px;">
            <thead style="background:#f7f8f6;">
                <tr>
                    <th style="padding:15px 22px;font-size:11px;color:#7b847d;">PRODUCT</th>
                    <th style="padding:15px 22px;font-size:11px;color:#7b847d;">PRICE</th>
                    <th style="padding:15px 22px;font-size:11px;color:#7b847d;">STOCK</th>
                    <th style="padding:15px 22px;font-size:11px;color:#7b847d;">STATUS</th>
                    <th style="padding:15px 22px;font-size:11px;color:#7b847d;">ACTIONS</th>
                </tr>
            </thead>

            <tbody id="productTable">
                @forelse($products as $product)
                    <tr class="product-row" style="border-top:1px solid #eef0ec;">

                        <td style="padding:14px 22px;">
                            <div style="display:flex;align-items:center;gap:13px;">
                                @if($product->image)
                                    <img
                                        src="{{ asset('storage/' . $product->image) }}"
                                        alt="{{ $product->name }}"
                                        style="width:52px;height:52px;object-fit:cover;border-radius:9px;"
                                    >
                                @else
                                    <div style="width:52px;height:52px;background:#f0f2ee;border-radius:9px;display:grid;place-items:center;color:#89928b;font-size:11px;">
                                        No image
                                    </div>
                                @endif

                                <div>
                                    <p class="product-name" style="font-size:13px;font-weight:700;">
                                        {{ $product->name }}
                                    </p>
                                    <p style="font-size:11px;color:#89928b;margin-top:4px;">
                                        Product #{{ $product->id }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        <td style="padding:14px 22px;font-size:13px;font-weight:700;">
                            ₱{{ number_format($product->price, 2) }}
                        </td>

                        <td style="padding:14px 22px;font-size:13px;">
                            {{ $product->stock_quantity }} units
                        </td>

                        <td style="padding:14px 22px;">
                            @if($product->stock_quantity <= 0)
                                <span style="background:#fff0ed;color:#b44436;padding:6px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                                    Out of Stock
                                </span>
                            @elseif($product->stock_quantity <= 5)
                                <span style="background:#fff5e7;color:#a66b24;padding:6px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                                    Low Stock
                                </span>
                            @else
                                <span style="background:#edf6ef;color:#477451;padding:6px 10px;border-radius:20px;font-size:11px;font-weight:700;">
                                    In Stock
                                </span>
                            @endif
                        </td>

                        <td style="padding:14px 22px;">
                            <div style="display:flex;gap:7px;align-items:center;">
                                <a href="{{ route('products.edit', $product) }}"
                                   class="product-btn"
                                   style="background:#edf1ed;color:#405849;">
                                    Edit
                                </a>

                                <form action="{{ route('products.destroy', $product) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete {{ addslashes($product->name) }}?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="product-btn"
                                            style="background:#fff0ed;color:#ad493d;">
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="padding:45px;text-align:center;color:#89928b;font-size:13px;">
                            No products found. Add your first product to get started.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div id="noSearchResults" style="display:none;padding:30px;text-align:center;color:#89928b;font-size:13px;">
        No matching products found.
    </div>

    <div style="padding:15px 22px;border-top:1px solid #eef0ec;font-size:12px;color:#89928b;">
        Showing {{ $products->count() }} product(s)
    </div>

</div>

<script>
    document.getElementById('productSearch').addEventListener('input', function () {
        const search = this.value.toLowerCase();
        const rows = document.querySelectorAll('.product-row');
        let visible = 0;

        rows.forEach(row => {
            const name = row.querySelector('.product-name').textContent.toLowerCase();
            const match = name.includes(search);

            row.style.display = match ? '' : 'none';

            if (match) visible++;
        });

        document.getElementById('noSearchResults').style.display =
            visible === 0 && rows.length > 0 ? 'block' : 'none';
    });
</script>

@endsection
