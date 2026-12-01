@extends('layouts.app')

@section('title', 'Add Product | Brew & Co.')

@section('content')

<style>
    .form-card {
        background: #fff;
        border: 1px solid #e9ece8;
        border-radius: 14px;
        padding: 28px;
    }

    .form-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
        color: #37443b;
    }

    .form-input {
        width: 100%;
        padding: 12px 14px;
        border: 1px solid #e1e6e0;
        border-radius: 8px;
        font-size: 13px;
        outline: none;
        background: #fff;
    }

    .form-input:focus {
        border-color: #718b78;
        box-shadow: 0 0 0 3px rgba(113,139,120,.12);
    }

    .form-group { margin-bottom: 21px; }

    .form-error {
        color: #b44436;
        font-size: 12px;
        margin-top: 6px;
    }

    .primary-btn {
        background: #26362f;
        color: white;
        padding: 12px 22px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        border: none;
        cursor: pointer;
    }

    .primary-btn:hover { background: #35473e; }

    .secondary-btn {
        background: #f0f2ee;
        color: #46564b;
        padding: 12px 22px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        text-decoration: none;
    }
</style>

<div style="margin-bottom:28px;">
    <p style="font-size:12px;color:#89928b;letter-spacing:1px;margin-bottom:8px;">
        MANAGEMENT / PRODUCTS / ADD
    </p>

    <h1 style="font-size:30px;font-weight:800;letter-spacing:-1px;">
        Add New Product
    </h1>

    <p style="font-size:13px;color:#89928b;margin-top:6px;">
        Add a new item to your café's inventory.
    </p>
</div>

@if($errors->any())
    <div style="background:#fff0ed;color:#a33d30;padding:14px 17px;border-radius:9px;margin-bottom:20px;font-size:13px;">
        Please correct the highlighted fields before submitting.
    </div>
@endif

<form action="{{ route('products.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;align-items:start;">

        {{-- Product Information --}}
        <div class="form-card">
            <h2 style="font-size:17px;font-weight:800;margin-bottom:5px;">
                Product Information
            </h2>

            <p style="font-size:12px;color:#89928b;margin-bottom:26px;">
                Enter the basic details of your product.
            </p>

            <div class="form-group">
                <label class="form-label">Product Name *</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    class="form-input"
                    placeholder="e.g. Caramel Macchiato"
                    maxlength="100"
                    required
                >
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Selling Price (₱) *</label>
                <input
                    type="number"
                    name="price"
                    value="{{ old('price') }}"
                    class="form-input"
                    placeholder="0.00"
                    step="0.01"
                    min="0.01"
                    required
                >
                @error('price')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Initial Stock Quantity *</label>
                <input
                    type="number"
                    name="stock_quantity"
                    value="{{ old('stock_quantity', 0) }}"
                    class="form-input"
                    placeholder="Enter available units"
                    min="0"
                    required
                >
                @error('stock_quantity')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div style="background:#f7f8f6;padding:15px;border-radius:9px;">
                <p style="font-size:12px;color:#718078;">
                    <strong>Inventory tip</strong><br>
                    Set the correct initial stock quantity. Inventory will automatically decrease whenever a sale is completed.
                </p>
            </div>
        </div>

        {{-- Product Image --}}
        <div class="form-card">
            <h2 style="font-size:17px;font-weight:800;margin-bottom:5px;">
                Product Image
            </h2>

            <p style="font-size:12px;color:#89928b;margin-bottom:22px;">
                Upload a photo to identify your product.
            </p>

            <div style="background:#f7f8f6;border:1px dashed #cbd4ca;border-radius:12px;padding:20px;text-align:center;">
                <div style="height:190px;display:flex;align-items:center;justify-content:center;margin-bottom:15px;">
                    <img
                        id="imagePreview"
                        src=""
                        alt="Image preview"
                        style="display:none;max-width:100%;max-height:185px;object-fit:contain;border-radius:9px;"
                    >

                    <div id="imagePlaceholder" style="color:#89928b;">
                        <div style="font-size:42px;margin-bottom:10px;">▧</div>
                        <p style="font-size:13px;font-weight:700;">No image selected</p>
                        <p style="font-size:11px;margin-top:5px;">Your preview will appear here.</p>
                    </div>
                </div>

                <label for="productImage"
                       style="display:inline-block;background:#26362f;color:#fff;padding:11px 17px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;">
                    Choose Image
                </label>

                <input
                    type="file"
                    name="image"
                    id="productImage"
                    accept="image/jpeg,image/png,image/webp"
                    style="display:none;"
                >

                <p id="fileName" style="font-size:11px;color:#89928b;margin-top:12px;">
                    JPG, PNG or WEBP · Maximum 2 MB
                </p>

                @error('image')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

    </div>

    {{-- Form Actions --}}
    <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:22px;">
        <a href="{{ route('products.index') }}" class="secondary-btn">
            Cancel
        </a>

        <button type="submit" class="primary-btn">
            Save Product →
        </button>
    </div>

</form>

<script>
    const imageInput = document.getElementById('productImage');
    const preview = document.getElementById('imagePreview');
    const placeholder = document.getElementById('imagePlaceholder');
    const fileName = document.getElementById('fileName');

    imageInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            preview.src = '';
            preview.style.display = 'none';
            placeholder.style.display = 'block';
            fileName.textContent = 'JPG, PNG or WEBP · Maximum 2 MB';
            return;
        }

        if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
            alert('Please select a JPG, PNG, or WEBP image.');
            this.value = '';
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Image must not exceed 2 MB.');
            this.value = '';
            return;
        }

        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
        placeholder.style.display = 'none';
        fileName.textContent = file.name;
    });
</script>

@endsection
