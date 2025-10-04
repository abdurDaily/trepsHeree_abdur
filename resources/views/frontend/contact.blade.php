@extends('frontend.layout')
@section('frontend-layout')
    <section class="py-20 bg-gradient-to-b from-white to-blue-50" id="contact">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <!-- Heading -->
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-bold text-gray-800 mb-4">
                    Get in <span class="text-[#fdb71c]">Touch</span>
                </h2>
                <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                    We’d love to hear from you! Whether you have a question, feedback,
                    or just want to say hello.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Contact Info -->
                <div class="space-y-8">
                    <div class="flex items-start space-x-4 bg-white shadow-sm rounded-2xl p-6 hover:shadow-lg transition">
                        <span class="text-[#ea580c] text-3xl">
                            <iconify-icon icon="mdi:map-marker-radius"></iconify-icon>
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">
                                Our Location
                            </h3>
                            <p class="text-gray-600">
                                {{ optional($contact)->location ?? 'No Location' }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 bg-white shadow-sm rounded-2xl p-6 hover:shadow-xl transition">
                        <span class="text-[#ea580c] text-3xl">
                            <iconify-icon icon="mdi:phone"></iconify-icon>
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">Call Us</h3>
                            @forelse(collect(optional($contact)->contact_numbers) as $number)
                                <p class="text-gray-600">{{ $number }}</p>
                            @empty
                                <p class="text-gray-600">No Number</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="flex items-start space-x-4 bg-white shadow-sm rounded-2xl p-6 hover:shadow-xl transition">
                        <span class="text-[#ea580c] text-3xl">
                            <iconify-icon icon="mdi:email"></iconify-icon>
                        </span>
                        <div>
                            <h3 class="text-xl font-semibold text-gray-800">Email Us</h3>

                            @forelse(collect(optional($contact)->emails) as $email)
                                <p class="text-gray-600">{{ $email }}</p>
                            @empty
                                <p class="text-gray-600">No Email</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="bg-white shadow-lg rounded-2xl p-8">
                    <form id="contactForm" class="space-y-6">
                        @csrf
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                            <input type="text" id="name" name="name" placeholder="Your Name" required
                                class="mt-2 w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#ea580c] focus:border-[#ea580c] px-4 py-3" />
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
                            <input type="number" id="phone" name="phone" placeholder="Your Contact number" required
                                class="mt-2 w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#ea580c] focus:border-[#ea580c] px-4 py-3" />
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="email" name="email" placeholder="you@example.com" required
                                class="mt-2 w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#ea580c] focus:border-[#ea580c] px-4 py-3" />
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-medium text-gray-700">Message</label>
                            <textarea id="message" name="message" rows="4" placeholder="Write your message here..." required
                                class="mt-2 w-full rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#ea580c] focus:border-[#ea580c] px-4 py-3"></textarea>
                        </div>

                        <button type="submit" id="submitButton"
                            class="w-full bg-[#fdb71c] hover:bg-[#d94e07] text-white font-semibold py-3 px-6 rounded-lg transition flex items-center justify-center">
                            <span id="buttonText">Send Message</span>
                            <svg id="buttonSpinner" class="hidden animate-spin ml-2 h-5 w-5 text-white"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                            </svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('front_end_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#contactForm').submit(function(e) {
                e.preventDefault();

                var form = $(this);
                var formData = new FormData(this);
                var button = $('#submitButton');
                var buttonText = $('#buttonText');
                var buttonSpinner = $('#buttonSpinner');

                // Show spinner
                button.attr('disabled', true);
                buttonText.text('Sending...');
                buttonSpinner.removeClass('hidden');

                $.ajax({
                    url: "{{ route('fontend.message') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        toastr.options = {
                            "closeButton": true,
                            "progressBar": true,
                            "positionClass": "toast-top-right",
                            "timeOut": "3000"
                        };
                        toastr.success("Your message has been sent successfully!");
                        form.trigger('reset');

                        // Reset button
                        button.attr('disabled', false);
                        buttonText.text('Send Message');
                        buttonSpinner.addClass('hidden');
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(key, value) {
                                toastr.options = {
                                    "closeButton": true,
                                    "progressBar": true,
                                    "positionClass": "toast-top-right",
                                    "timeOut": "5000"
                                };
                                toastr.error(value[0]);
                            });
                        } else {
                            toastr.error("Something went wrong. Please try again.");
                        }

                        // Reset button
                        button.attr('disabled', false);
                        buttonText.text('Send Message');
                        buttonSpinner.addClass('hidden');
                    }
                });
            });
        });
    </script>
@endpush

@push('front_end_css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
@endpush
