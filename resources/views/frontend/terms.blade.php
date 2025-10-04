@extends('frontend.layout')
@section('frontend-layout')
    <section class="py-12 bg-gray-50">
        <div class="max-w-3xl mx-auto px-6 sm:px-10 bg-white rounded-2xl shadow-sm p-10">
            <h3 class="text-3xl font-semibold text-center text-[#137092] mb-6">
                Terms & Conditions
            </h3>
            <div class="space-y-6 text-gray-700 leading-relaxed text-sm">

                <p class="italic text-xs text-gray-500">
                    {!! $termsCondition->description !!}
                </p>
            </div>
        </div>
        </div>
    </section>
@endsection
