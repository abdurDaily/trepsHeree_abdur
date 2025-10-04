@extends('backend.layouts')

@section('backend_contains')
<div class="container-fluid pb-4">

    {{-- Toastr Success --}}
    @if (session('success'))
        <script>
            window.addEventListener('DOMContentLoaded', () => {
                if (window.toastr) {
                    toastr.success(@json(session('success')));
                } else {
                    console.log('Success:', @json(session('success')));
                }
            });
        </script>
    @endif

    <div class="row g-4">

        @forelse ($visas as $visa)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">

                    {{-- Featured Visa Image --}}
                    @if ($visa->country)
                        <img src="{{ asset('storage/' . ($visa->country->image ?? '')) }}"
                             alt="{{ $visa->country->img_alt_text ?? '' }}"
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                    @endif

                    <div class="card-body d-flex flex-column">

                        {{-- Visa Title --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0">{{ $visa->title }}</h5>
                            @if ($visa->featured)
                                <span class="badge bg-warning text-dark">Featured</span>
                            @endif
                        </div>

                        {{-- Country Name --}}
                        @if ($visa->country)
                            <span class="mb-2 d-block">{{ $visa->country->country_name }}</span>
                        @endif

                        {{-- Visa Types --}}
                        @if (!empty($visa->visa_type))
                            <p class="mb-1"><strong>Types:</strong> {{ implode(', ', $visa->visa_type) }}</p>
                        @endif

                        {{-- Fees --}}
                        <p class="mb-1"><strong>Fee:</strong> ৳{{ $visa->fee ?? 0 }}</p>
                        <p class="mb-1"><strong>Service Charge:</strong> ৳{{ $visa->service_charge ?? 0 }}</p>
                        <p class="mb-1"><strong>Total:</strong> ৳{{ $visa->total_cost ?? 0 }}</p>

                        {{-- Status Toggle --}}
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input status-switch" type="checkbox" role="switch"
                                   data-id="{{ $visa->id }}" id="statusSwitch{{ $visa->id }}"
                                   {{ $visa->status ? 'checked' : '' }}>
                            <label class="form-check-label" for="statusSwitch{{ $visa->id }}">
                                {{ $visa->status ? 'Active' : 'Inactive' }}
                            </label>
                        </div>

                        {{-- Actions --}}
                        <div class="mt-auto d-flex justify-content-between gap-2 flex-wrap">
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#viewVisaModal{{ $visa->id }}">
                                Details
                            </button>

                            @role(['editor', 'admin'])
                                <a href="{{ route('dashboard.visa.edit', $visa->id) }}"
                                   class="btn btn-sm btn-warning">Edit</a>
                            @endrole

                            @role(['admin'])
                                <form action="{{ route('dashboard.visa.destroy', $visa->id) }}" method="POST"
                                      class="d-inline delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger btn-delete">Delete</button>
                                </form>
                            @endrole
                        </div>

                    </div>
                </div>
            </div>

            {{-- Details Modal --}}
            <div class="modal fade" id="viewVisaModal{{ $visa->id }}" tabindex="-1"
                 aria-labelledby="viewVisaModalLabel{{ $visa->id }}" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="viewVisaModalLabel{{ $visa->id }}">{{ $visa->title }} Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Country:</strong> {{ $visa->country->country_name ?? 'N/A' }}</p>
                            <p><strong>Visa Types:</strong> {{ !empty($visa->visa_type) ? implode(', ', $visa->visa_type) : 'N/A' }}</p>
                            <p><strong>Fee:</strong> ৳{{ $visa->fee ?? 0 }}</p>
                            <p><strong>Service Charge:</strong> ৳{{ $visa->service_charge ?? 0 }}</p>
                            <p><strong>Total Cost:</strong> ৳{{ $visa->total_cost ?? 0 }}</p>
                            <hr>
                            <p><strong>Validity:</strong> {{ $visa->validity ?? 'N/A' }}</p>
                            <p><strong>Stay Duration:</strong> {{ $visa->stay_duration ?? 'N/A' }}</p>
                            <p><strong>Processing Time:</strong> {{ $visa->processing_time ?? 'N/A' }}</p>
                            <hr>

                            {{-- Array & Rich Text Fields --}}
                            @php
                                $sections = [
                                    'Requirements' => $visa->requirements,
                                    'Overview' => $visa->overview,
                                    'Benefits' => $visa->benefits,
                                    'Notes' => $visa->notes,
                                    'Procedure' => $visa->procedure ?? [],
                                    'Eligibility' => $visa->eligibility ?? [],
                                    'Document Checklist' => $visa->document_checklist ?? [],
                                    'Processing Steps' => $visa->processing_steps ?? [],
                                ];
                            @endphp

                            @foreach ($sections as $title => $content)
                                <h6 class="mt-3">{{ $title }}:</h6>
                                @if (is_array($content))
                                    @if(!empty($content))
                                        <ul>
                                            @foreach ($content as $item)
                                                <li>{{ $item }}</li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p>N/A</p>
                                    @endif
                                @else
                                    <div>{!! $content ?: 'N/A' !!}</div>
                                @endif
                            @endforeach

                            {{-- FAQs --}}
                            <h6 class="mt-3">FAQs:</h6>
                            @if (!empty($visa->faqs))
                                <ul>
                                    @foreach ($visa->faqs as $faq)
                                        <li>
                                            <strong>{{ $faq['question'] ?? '' }}</strong>: {{ $faq['answer'] ?? '' }}
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <p>N/A</p>
                            @endif

                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

        @empty
            <div class="alert alert-danger text-center w-100">
                No visa found.
            </div>
        @endforelse

    </div>
</div>
@endsection

@push('backend_css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
@endpush

@push('backend_js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ====== Status Toggle AJAX ======
    document.querySelectorAll('.status-switch').forEach(function(switchEl) {
        switchEl.addEventListener('change', function() {
            const visaId = this.dataset.id;
            const status = this.checked ? 1 : 0;
            const label = this.nextElementSibling;

            fetch("{{ route('dashboard.visa.toggleStatus') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ id: visaId, status: status })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    label.textContent = status ? 'Active' : 'Inactive';
                    toastr.success(data.message);
                } else {
                    toastr.error('Failed to update status');
                    switchEl.checked = !status;
                }
            })
            .catch(err => {
                console.error(err);
                toastr.error('Something went wrong');
                switchEl.checked = !status;
            });
        });
    });

    // ====== Delete Confirmation ======
    document.querySelectorAll('.btn-delete').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

});
</script>
@endpush
