
@extends('layouts.app')

@section('title', 'Edit Customer')

@section('content')
    <div style="max-width: 700px; margin: 0 auto;">

        <div style="margin-bottom: 28px;">
            <a href="{{ route('customers.index') }}"
               style="color: #718078; text-decoration: none; font-size: 13px;">
                ← Back to Customers
            </a>

            <h1 style="font-size: 28px; margin: 14px 0 6px; color: #26362f;">
                Edit Customer
            </h1>

            <p style="color: #849087; font-size: 14px; margin: 0;">
                Update the customer's information below.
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

        <div style="background: #fff; border: 1px solid #e9ebe6; border-radius: 14px; padding: 28px;">

            <form action="{{ route('customers.update', $customer->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="margin-bottom: 20px;">
                    <label for="full_name" style="display: block; font-size: 13px; font-weight: 700; color: #35443b; margin-bottom: 8px;">
                        Full Name <span style="color: #b54735;">*</span>
                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="{{ old('full_name', $customer->full_name) }}"
                        placeholder="Enter customer's full name"
                        maxlength="100"
                        required
                        style="width: 100%; padding: 12px 14px; border: 1px solid #dfe4dd; border-radius: 8px; font-size: 14px;"
                    >
                </div>

                <div style="margin-bottom: 20px;">
                    <label for="email" style="display: block; font-size: 13px; font-weight: 700; color: #35443b; margin-bottom: 8px;">
                        Email Address <span style="color: #b54735;">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $customer->email) }}"
                        placeholder="customer@example.com"
                        maxlength="100"
                        required
                        style="width: 100%; padding: 12px 14px; border: 1px solid #dfe4dd; border-radius: 8px; font-size: 14px;"
                    >
                </div>

                <div style="margin-bottom: 26px;">
                    <label for="phone" style="display: block; font-size: 13px; font-weight: 700; color: #35443b; margin-bottom: 8px;">
                        Phone Number
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $customer->phone) }}"
                        placeholder="Enter phone number"
                        style="width: 100%; padding: 12px 14px; border: 1px solid #dfe4dd; border-radius: 8px; font-size: 14px;"
                    >
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #edf0eb; padding-top: 20px;">
                    <a
                        href="{{ route('customers.index') }}"
                        style="padding: 11px 18px; border: 1px solid #dfe4dd; border-radius: 8px; color: #526158; text-decoration: none; font-size: 13px; font-weight: 600;"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        style="padding: 11px 20px; background: #263a30; color: white; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;"
                    >
                        Update Customer
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
