@extends('frontend.layout')

@section('frontend-layout')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-3xl mx-auto bg-white shadow-lg rounded-xl p-8 border border-gray-200">
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">Tour Package Booking Confirmed</h2>

        <div class="space-y-4 text-gray-700">
            <div class="flex justify-between">
                <span class="font-semibold">Order ID:</span>
                <span>{{ $order->unique_id }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-semibold">Package:</span>
                <span>{{ $order->title }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-semibold">Persons:</span>
                <span>{{ $order->persons }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-semibold">Total:</span>
                <span>৳ {{ number_format($order->total, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-semibold">Payment Method:</span>
                <span>{{ strtoupper($order->payment_method) }}</span>
            </div>
            <div class="flex justify-between">
                <span class="font-semibold">Payment Status:</span>
                <span
                    class="{{ $order->payment_status === 'paid' ? 'text-green-600 font-bold' : 'text-red-600 font-bold' }}">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
        </div>

        <div class="mt-8 text-center">
            <a class="inline-block bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 px-6 rounded-md shadow-md transition"
                href="{{ route('order.invoice', $order->unique_id) }}" target="_blank">
                View Invoice
            </a>
        </div>

        <div class="mt-6 text-center text-gray-500 text-sm">
            We'll send you an email confirmation shortly. Thank you for booking with us!
        </div>
    </div>
</div>
@endsection
