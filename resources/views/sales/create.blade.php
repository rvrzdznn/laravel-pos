
@extends('layouts.app')

@section('title', 'Record Sale')

@section('content')
    <div style="max-width: 850px; margin: 0 auto;">

        <div style="margin-bottom: 28px;">
            <a href="{{ route('sales.index') }}"
               style="color: #718078; text-decoration: none; font-size: 13px;">
                ← Back to Sales History
            </a>

            <h1 style="font-size: 28px; color: #26362f; margin: 14px 0 6px;">
                Record a Sale
            </h1>

            <p style="font-size: 14px; color: #849087; margin: 0;">
                Select a product, assign a customer, and complete the transaction.
            </p>
        </div>

        @if ($errors->any())
            <div style="background: #fff0ed; color: #b54735; padding: 14px 18px; border-radius: 9px; margin-bottom: 20px;">
                <strong>Please check the following:</strong>
                <ul style="margin: 8px 0 0; padding-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('sales.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: minmax(0, 1fr) 260px; gap: 20px; align-items: start;">

                <div style="background: white; border: 1px solid #e9ebe6; border-radius: 14px; padding: 26px;">

                    <h2 style="font-size: 16px; color: #26362f; margin: 0 0 22px;">
                        Transaction Details
                    </h2>

                    <div style="margin-bottom: 22px;">
                        <label for="product_id" style="display: block; font-size: 13px; font-weight: 700; color: #35443b; margin-bottom: 8px;">
                            Select Product <span style="color: #b54735;">*</span>
                        </label>

                        <select
                            id="product_id"
                            name="product_id"
                            required
                            style="width: 100%; padding: 12px 14px; border: 1px solid #dfe4dd; border-radius: 8px; font-size: 14px; background: white;"
                        >
                            <option value="">Choose a product</option>

                            @foreach ($products as $product)
                                <option
                                    value="{{ $product->id }}"
                                    data-price="{{ $product->price }}"
                                    data-stock="{{ $product->stock_quantity }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}
                                >
                                    {{ $product->name }} — ₱{{ number_format($product->price, 2) }} ({{ $product->stock_quantity }} available)
                                </option>
                            @endforeach
                        </select>

                        @error('product_id')
                            <p style="color: #b54735; font-size: 12px; margin: 6px 0 0;">{{ $message }}</p>
                        @enderror

                        <p id="stock-info" style="font-size: 12px; color: #849087; margin: 8px 0 0;">
                            Choose a product to view available stock.
                        </p>
                    </div>

                    <div style="margin-bottom: 22px;">
                        <label for="customer_id" style="display: block; font-size: 13px; font-weight: 700; color: #35443b; margin-bottom: 8px;">
                            Customer
                        </label>

                        <select
                            id="customer_id"
                            name="customer_id"
                            style="width: 100%; padding: 12px 14px; border: 1px solid #dfe4dd; border-radius: 8px; font-size: 14px; background: white;"
                        >
                            <option value="">Walk-in Customer</option>

                            @foreach ($customers as $customer)
                                <option
                                    value="{{ $customer->id }}"
                                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}
                                >
                                    {{ $customer->full_name }}
                                </option>
                            @endforeach
                        </select>

                        @error('customer_id')
                            <p style="color: #b54735; font-size: 12px; margin: 6px 0 0;">{{ $message }}</p>
                        @enderror

                        <p style="font-size: 12px; color: #849087; margin: 8px 0 0;">
                            Leave blank for a walk-in customer.
                        </p>
                    </div>

                    <div style="margin-bottom: 10px;">
                        <label for="quantity" style="display: block; font-size: 13px; font-weight: 700; color: #35443b; margin-bottom: 8px;">
                            Quantity <span style="color: #b54735;">*</span>
                        </label>

                        <input
                            type="number"
                            id="quantity"
                            name="quantity"
                            value="{{ old('quantity', 1) }}"
                            min="1"
                            step="1"
                            required
                            style="width: 100%; padding: 12px 14px; border: 1px solid #dfe4dd; border-radius: 8px; font-size: 14px;"
                        >

                        @error('quantity')
                            <p style="color: #b54735; font-size: 12px; margin: 6px 0 0;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div style="border-top: 1px solid #edf0eb; margin-top: 26px; padding-top: 20px; display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap;">
                        <a
                            href="{{ route('sales.index') }}"
                            style="padding: 11px 18px; border: 1px solid #dfe4dd; border-radius: 8px; color: #526158; text-decoration: none; font-size: 13px; font-weight: 600;"
                        >
                            Cancel
                        </a>

                        <button
                            type="submit"
                            style="padding: 11px 20px; background: #263a30; color: white; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;"
                        >
                            Complete Sale
                        </button>
                    </div>
                </div>

                <div style="background: #263a30; border-radius: 14px; padding: 24px; color: white;">
                    <p style="font-size: 11px; letter-spacing: 1.5px; color: #bdc9bf; font-weight: 700; margin: 0 0 22px;">
                        ORDER SUMMARY
                    </p>

                    <div style="margin-bottom: 20px;">
                        <p style="font-size: 12px; color: #bdc9bf; margin: 0 0 6px;">Selected Product</p>
                        <p id="summary-product" style="font-size: 15px; font-weight: 600; margin: 0;">
                            No product selected
                        </p>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 14px; font-size: 13px;">
                        <span style="color: #bdc9bf;">Unit Price</span>
                        <span id="summary-price">₱0.00</span>
                    </div>

                    <div style="display: flex; justify-content: space-between; margin-bottom: 22px; font-size: 13px;">
                        <span style="color: #bdc9bf;">Quantity</span>
                        <span id="summary-quantity">1</span>
                    </div>

                    <div style="border-top: 1px solid #53665a; padding-top: 20px;">
                        <p style="font-size: 12px; color: #bdc9bf; margin: 0 0 8px;">
                            Estimated Total
                        </p>

                        <p id="summary-total" style="font-size: 28px; font-weight: 800; margin: 0;">
                            ₱0.00
                        </p>
                    </div>

                    <p style="font-size: 11px; line-height: 1.6; color: #bdc9bf; margin: 22px 0 0;">
                        Inventory will automatically be updated after the sale is successfully recorded.
                    </p>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const productSelect = document.getElementById('product_id');
            const quantityInput = document.getElementById('quantity');

            const summaryProduct = document.getElementById('summary-product');
            const summaryPrice = document.getElementById('summary-price');
            const summaryQuantity = document.getElementById('summary-quantity');
            const summaryTotal = document.getElementById('summary-total');
            const stockInfo = document.getElementById('stock-info');

            const peso = new Intl.NumberFormat('en-PH', {
                style: 'currency',
                currency: 'PHP'
            });

            function updateSummary() {
                const selectedOption = productSelect.options[productSelect.selectedIndex];
                const quantity = Math.max(1, parseInt(quantityInput.value) || 1);

                if (!selectedOption || !selectedOption.value) {
                    summaryProduct.textContent = 'No product selected';
                    summaryPrice.textContent = '₱0.00';
                    summaryQuantity.textContent = quantity;
                    summaryTotal.textContent = '₱0.00';
                    stockInfo.textContent = 'Choose a product to view available stock.';
                    quantityInput.removeAttribute('max');
                    return;
                }

                const price = parseFloat(selectedOption.dataset.price) || 0;
                const stock = parseInt(selectedOption.dataset.stock) || 0;

                summaryProduct.textContent = selectedOption.text.split(' — ')[0];
                summaryPrice.textContent = peso.format(price);
                summaryQuantity.textContent = quantity;
                summaryTotal.textContent = peso.format(price * quantity);

                stockInfo.textContent = 'Available stock: ' + stock + ' units';

                if (quantity > stock) {
                    stockInfo.textContent += ' — Not enough stock for this quantity.';
                    stockInfo.style.color = '#b54735';
                } else {
                    stockInfo.style.color = '#849087';
                }

                quantityInput.max = stock;
            }

            productSelect.addEventListener('change', updateSummary);
            quantityInput.addEventListener('input', updateSummary);

            updateSummary();
        });
    </script>

    <style>
        @media (max-width: 760px) {
            .page-content form > div {
                grid-template-columns: 1fr !important;
            }
        }
    </style>
@endsection
