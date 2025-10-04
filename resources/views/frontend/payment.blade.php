@extends('frontend.layout')

@section('frontend-layout')
    <div class="bg-[#d4dee6] min-h-screen">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

                {{-- Checkout Form --}}
                <div class="lg:col-span-2 bg-white shadow-xl rounded-2xl p-10 border border-gray-100">
                    <h2 class="text-3xl font-extrabold text-gray-800 mb-8 flex items-center gap-3 border-b pb-4">
                        <span class="iconify text-indigo-600 text-2xl" data-icon="mdi:account"></span>
                        Billing Information
                    </h2>

                    <form id="checkoutForm" action="{{ route('payment') }}" method="POST" class="space-y-8">
                        @csrf
                        <input type="hidden" name="package_id" value="{{ $tourPackage->id }}">

                        {{-- Full Name --}}
                        <div>
                            <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">Full Name <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                                    <span class="iconify" data-icon="mdi:account-circle"></span>
                                </span>
                                <input type="text" id="name" name="name"
                                    class="pl-10 block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm p-3 text-gray-800"
                                    required>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">Email Address <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                                    <span class="iconify" data-icon="mdi:email-outline"></span>
                                </span>
                                <input type="email" id="email" name="email"
                                    class="pl-10 block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm p-3 text-gray-800"
                                    required>
                            </div>
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-gray-700 mb-2">Phone Number <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                                    <span class="iconify" data-icon="mdi:phone"></span>
                                </span>
                                <input type="text" id="phone" name="phone"
                                    class="pl-10 block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm p-3 text-gray-800"
                                    required>
                            </div>
                        </div>

                        {{-- Number of Persons --}}
                        <div>
                            <label for="persons" class="block text-sm font-semibold text-gray-700 mb-2">
                                Number of Persons <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-3 flex items-center text-gray-400">
                                    <span class="iconify" data-icon="mdi:account-multiple"></span>
                                </span>
                                <input type="number" id="persons" name="persons" min="1" value="1"
                                    class="pl-10 block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm p-3 text-gray-800"
                                    required>
                            </div>
                        </div>

                        {{-- Address --}}
                        <div>
                            <label for="address" class="block text-sm font-semibold text-gray-700 mb-2">Address <span
                                    class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute top-3 left-3 text-gray-400">
                                    <span class="iconify" data-icon="mdi:map-marker"></span>
                                </span>
                                <textarea id="address" name="address" rows="3"
                                    class="pl-10 block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm p-3 text-gray-800 resize-none"
                                    required></textarea>
                            </div>
                        </div>

                        {{-- City & ZIP --}}
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label for="city" class="block text-sm font-semibold text-gray-700 mb-2">City <span
                                        class="text-red-500">*</span></label>
                                <input type="text" id="city" name="city"
                                    class="block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm p-3 text-gray-800"
                                    required>
                            </div>
                            <div>
                                <label for="zip" class="block text-sm font-semibold text-gray-700 mb-2">ZIP Code <span
                                        class="text-red-500">*</span></label>
                                <input type="text" id="zip" name="zip"
                                    class="block w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 shadow-sm p-3 text-gray-800"
                                    required>
                            </div>
                        </div>

                        {{-- Payment Method --}}
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                                <span class="iconify text-indigo-600 text-xl" data-icon="mdi:credit-card-outline"></span>
                                Payment Method <span class="text-red-500">*</span>
                            </h3>
                            <div class="space-y-3">
                                <label
                                    class="flex items-center p-4 border rounded-xl cursor-pointer hover:border-indigo-500 transition gap-3 shadow-sm">
                                    <input type="radio" name="payment_method" value="cod" checked required
                                        class="text-indigo-600 focus:ring-indigo-500">
                                    <span class="iconify text-green-500 text-xl" data-icon="mdi:cash"></span>
                                    <span class="text-gray-700 font-medium">Cash on Delivery</span>
                                </label>
                                <label
                                    class="flex items-center p-4 border rounded-xl cursor-pointer hover:border-indigo-500 transition gap-3 shadow-sm">
                                    <input type="radio" name="payment_method" value="online" required
                                        class="text-indigo-600 focus:ring-indigo-500">
                                    <span class="iconify text-blue-500 text-xl" data-icon="mdi:credit-card"></span>
                                    <span class="text-gray-700 font-medium">Online Payment</span>
                                </label>
                            </div>
                        </div>

                        {{-- Submit --}}
                        <div class="pt-6">
                            <button type="submit"
                                class="w-full bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white text-lg font-semibold py-3 rounded-lg shadow-lg transition transform hover:scale-[1.03] flex items-center justify-center gap-2">
                                <span class="iconify text-xl" data-icon="mdi:cart-check"></span>
                                Place Order
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Order Summary --}}
                <div
                    class="bg-gradient-to-br from-white to-gray-50 border border-gray-200 shadow-xl rounded-2xl p-8 h-fit lg:sticky lg:top-24 hover:shadow-2xl transition">
                    <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                        <span class="iconify text-indigo-600 text-xl" data-icon="mdi:receipt-text-outline"></span>
                        Order Summary
                    </h2>

                    <div class="flex justify-between py-2 text-gray-700">
                        <span>Per Person Cost</span>
                        <span id="summary-per-person" class="font-medium text-gray-900">
                            ৳ {{ number_format($tourPackage->sale_price, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between py-2 text-gray-700">
                        <span>Number of Persons</span>
                        <span id="summary-persons" class="font-medium text-gray-900">1</span>
                    </div>

                    <div class="flex justify-between font-bold text-xl border-t pt-5 mt-4 text-gray-900">
                        <span>Total Amount</span>
                        <span id="summary-total">৳ {{ number_format($tourPackage->sale_price, 2) }}</span>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection


@push('front_end_js')
    <script>
        // Force reload when navigating back
        window.addEventListener('pageshow', function(event) {
            if (event.persisted || window.performance && window.performance.navigation.type === 2) {
                // Reload page to reset inputs
                window.location.reload();
            }
        });


        const personsInput = document.getElementById('persons');
        const summaryPersons = document.getElementById('summary-persons');
        const summaryTotal = document.getElementById('summary-total');

        // Get per person price from backend
        const perPersonPrice = {{ $tourPackage->sale_price }};

        // Function to update summary
        function updateSummary() {
            const persons = parseInt(personsInput.value) || 1;
            summaryPersons.textContent = persons;
            const total = perPersonPrice * persons;
            summaryTotal.textContent =
                `৳ ${total.toLocaleString(undefined, {minimumFractionDigits: 2, maximumFractionDigits: 2})}`;
        }

        // Initial load
        updateSummary();

        // Update on input change
        personsInput.addEventListener('input', updateSummary);
    </script>
@endpush
