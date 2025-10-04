@extends('frontend.layout')
@section('frontend-layout')
<!-- CHECKOUT -->
<section class="py-12">
    <div class="max-w-3xl mx-auto px-6 sm:px-10 bg-white rounded-2xl shadow-lg p-10">
        <!-- Title -->
        <h2 class="text-4xl font-extrabold text-center text-[#137092] mb-8">
            Complete Your Booking
        </h2>

        <!-- Booking Form -->
        <form class="space-y-8" id="bookingForm">
            <!-- Personal Info -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                    <input type="text" id="name" required placeholder="John Doe"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#137092]" />
                </div>
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address *</label>
                    <input type="email" id="email" required placeholder="email@example.com"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#137092]" />
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone Number *</label>
                    <input type="tel" id="phone" required placeholder="+880 1X-XXXX-XXXX"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#137092]" />
                </div>
                <div>
                    <label for="date" class="block text-sm font-medium text-gray-700 mb-1">Travel Date *</label>
                    <input type="date" id="date" required
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#137092]" />
                </div>
            </div>

            <!-- Number of Travelers -->
            <div>
                <label for="travelers" class="block text-sm font-medium text-gray-700 mb-1">Number of Travelers
                    *</label>
                <input type="number" id="travelers" min="1" value="1" required
                    oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#137092]" />
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Notes (Optional)</label>
                <textarea id="notes" rows="3" placeholder="Any special requests?"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#137092]"></textarea>
            </div>

            <!-- Promo Code (Responsive) -->
            <div>
                <label for="promoCode" class="block text-sm font-medium text-gray-700 mb-1">Promo Code</label>
                <div class="flex flex-col sm:flex-row sm:space-x-3 space-y-3 sm:space-y-0">
                    <input type="text" id="promoCode" placeholder="Enter promo code"
                        class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#137092]" />
                    <button type="button" id="applyPromo"
                        class="px-5 py-3 bg-[#137092] text-white rounded-lg hover:bg-[#0f5c70] transition w-full sm:w-auto">
                        Apply
                    </button>
                </div>
                <p id="promoMessage" class="text-sm mt-2"></p>
            </div>

            <!-- Payment Summary -->
            <div class="border-t pt-6">
                <h3 class="text-2xl font-semibold text-gray-800 mb-4">
                    Payment Summary
                </h3>
                <div class="space-y-3 text-gray-600 text-base">
                    <div class="flex justify-between">
                        <span>Base Price per Traveler</span>
                        <span>$<span id="unitPrice">2,499</span></span>
                    </div>
                    <div class="flex justify-between">
                        <span>Total Travelers</span>
                        <span id="totalTravelersText">1</span>
                    </div>
                    <div class="flex justify-between" id="discountRow" style="display: none">
                        <span>Discount (20%)</span>
                        <span>-$<span id="discountAmount">0</span></span>
                    </div>
                    <div class="flex justify-between font-semibold text-[#FDB71C] text-xl border-t pt-3">
                        <span>Total Price</span>
                        <span>$<span id="totalPrice">2,499</span></span>
                    </div>
                </div>
            </div>

            <!-- Terms -->
            <div class="flex items-start space-x-2 text-sm text-gray-600">
                <input id="agree" type="checkbox" required class="mt-1 text-[#137092] focus:ring-[#137092]" />
                <label for="agree">
                    I agree to the
                    <a href="{{ route('fontend.terms') }}" class="text-[#137092] underline hover:text-[#0f5c70]">Terms & Conditions</a>
                    and
                    <a href="" class="text-[#137092] underline hover:text-[#0f5c70]">Refund Policy</a>.
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-gradient-to-r from-[#137092] to-[#0f5c70] text-white font-semibold py-4 rounded-xl shadow-md hover:shadow-xl hover:scale-105 transition-transform duration-300 text-lg">
                Proceed to Payment
            </button>
        </form>
    </div>
</section>
@endsection
