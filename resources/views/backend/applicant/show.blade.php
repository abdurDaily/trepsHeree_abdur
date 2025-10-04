@extends('backend.layouts')

@section('backend_contains')
<div class="container pb-5">
    <h4 class="mb-4 text-center">Applicant Tracking</h4>

    {{-- Search & Filter --}}
    <div class="d-flex flex-column flex-md-row justify-content-between mb-4 gap-2">
        {{-- Search Form --}}
        <form action="{{ route('dashboard.visa.show') }}" method="GET" class="flex-grow-1">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Search applicants..."
                    value="{{ request('search') }}">
                <button class="btn btn-primary" type="submit">Search</button>
            </div>
        </form>

        {{-- Filter Buttons --}}
        <div class="d-flex flex-wrap gap-2">
            {{-- All Applicants --}}
            <form action="{{ route('dashboard.visa.show') }}" method="GET">
                <input type="hidden" name="filter" value="all">
                <button type="submit"
                    class="btn {{ request('filter') === 'all' || !request('filter') ? 'btn-secondary' : 'btn-outline-secondary' }}">
                    All
                </button>
            </form>

            {{-- Read Applicants --}}
            <form action="{{ route('dashboard.visa.show') }}" method="GET">
                <input type="hidden" name="filter" value="read">
                <button type="submit"
                    class="btn {{ request('filter') === 'read' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Read
                </button>
            </form>

            {{-- Unread Applicants --}}
            <form action="{{ route('dashboard.visa.show') }}" method="GET">
                <input type="hidden" name="filter" value="unread">
                <button type="submit"
                    class="btn {{ request('filter') === 'unread' ? 'btn-danger' : 'btn-outline-danger' }}">
                    Unread
                </button>
            </form>
        </div>
    </div>

    @if($applicants->count())
    <div class="row g-4">
        @foreach($applicants as $key => $applicant)
        @php
        $is_read = !empty($applicant->remark);
        @endphp

        <div class="col-12">
            <div class="card shadow-sm border {{ $is_read ? 'border-success' : 'border-primary' }} rounded-3">
                <div class="card-body d-flex flex-column flex-md-row justify-content-between gap-3">

                    {{-- Applicant Details --}}
                    <div class="flex-grow-1">
                        <h5 class="card-title mb-3 d-flex align-items-center flex-wrap">
                            #{{ $applicants->firstItem() + $key }} - {{ $applicant->name }} {{ $applicant->surname }}
                            @if(!$is_read)
                            <span class="badge bg-primary ms-2">New</span>
                            @else
                            <iconify-icon icon="mdi:check-circle" width="20" height="20" class="text-success ms-2">
                            </iconify-icon>
                            @endif
                        </h5>

                        <div class="mb-2">
                            <p class="mb-1"><strong>Email:</strong> {{ $applicant->email }}</p>
                            <p class="mb-1"><strong>Phone:</strong> {{ $applicant->applicant_phone ?? 'N/A' }}</p>
                            <p class="mb-1"><strong>Alternate Phone:</strong> {{ $applicant->applicant_phone_alter ??
                                'N/A' }}</p>
                            <p class="mb-1"><strong>Address:</strong> {{ $applicant->applicant_address }}</p>
                        </div>

                        {{-- Remark --}}
                        <div class="mb-2">
                            <p class="mb-1"><strong>Remark:</strong></p>
                            <form action="{{ route('dashboard.visa.remark', $applicant->id) }}" method="POST"
                                class="d-flex gap-2 align-items-start">
                                @csrf
                                <textarea name="remark"
                                    class="form-control form-control-sm rounded-2 shadow-sm flex-grow-1"
                                    placeholder="Add remark" rows="3"
                                    style="resize: vertical; padding: 8px; border: 1px solid #ced4da; transition: border-color 0.3s, box-shadow 0.3s;"
                                    onfocus="this.style.borderColor='#facc15'; this.style.boxShadow='0 0 0 2px rgba(250, 204, 21, 0.25)';"
                                    onblur="this.style.borderColor='#ced4da'; this.style.boxShadow='none';">{{ $applicant->remark }}</textarea>
                                <button type="submit" class="btn btn-secondary btn-sm">Save</button>
                            </form>
                        </div>

                        <small class="text-muted d-block mt-2">{{ $applicant->created_at->format('d M Y, h:i A')
                            }}</small>
                    </div>

                    {{-- Actions --}}
                    <div class="d-flex flex-column flex-shrink-0 gap-2 align-items-center">
                        {{-- View Details Button --}}
                        <button type="button"
                            class="btn btn-info btn-sm d-flex justify-content-center align-items-center"
                            data-bs-toggle="modal" data-bs-target="#applicantDetailsModal{{ $applicant->id }}"
                            title="View Details">
                            <iconify-icon icon="mdi:information" width="20" height="20"></iconify-icon>
                        </button>

                        {{-- Delete Applicant --}}
                        <form action="{{ route('dashboard.visa.destroy', $applicant->id) }}" method="POST"
                            class="delete-applicant-form w-100">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="btn btn-danger btn-sm d-flex justify-content-center align-items-center"
                                title="Delete">
                                <iconify-icon icon="mdi:delete" width="20" height="20"></iconify-icon>
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        {{-- Applicant Details Modal --}}
        {{-- Applicant Details Modal --}}
        <div class="modal fade" id="applicantDetailsModal{{ $applicant->id }}" tabindex="-1"
            aria-labelledby="applicantDetailsModalLabel{{ $applicant->id }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable modal-lg">
                <div class="modal-content shadow-sm rounded-3">
                    <div class="modal-header bg-primary text-white">
                        <h5 class="modal-title" id="applicantDetailsModalLabel{{ $applicant->id }}">
                            Applicant Details - {{ $applicant->name }} {{ $applicant->surname }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                            aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">

                        {{-- Basic Info --}}
                        <div class="mb-3">
                            <h6 class="fw-bold text-secondary">Basic Information</h6>
                            <p class="mb-1"><strong>Email:</strong> {{ $applicant->email }}</p>
                            <p class="mb-1"><strong>Phone:</strong> {{ $applicant->applicant_phone ?? 'N/A' }}</p>
                            <p class="mb-1"><strong>Alternate Phone:</strong> {{ $applicant->applicant_phone_alter ??
                                'N/A' }}</p>
                            <p class="mb-1"><strong>Address:</strong> {{ $applicant->applicant_address ?? 'N/A' }}</p>
                            <p class="mb-1"><strong>Remark:</strong> {{ $applicant->remark ?? 'N/A' }}</p>
                            <p class="mb-0 text-muted"><small>Submitted on: {{ $applicant->created_at->format('d M Y,
                                    h:i A') }}</small></p>
                        </div>

                        {{-- Documents --}}
                        @if($applicant->visaDocuments && $applicant->visaDocuments->count())
                        <hr>
                        <h6 class="fw-bold text-secondary mb-3">Uploaded Documents</h6>
                        <div class="row g-3">
                            @foreach($applicant->visaDocuments as $doc)
                            @php
                            $fields = [
                            'passport_scanned_copy' => 'Passport Scanned Copy',
                            'bank_statement' => 'Bank Statement',
                            'bank_solvency_certificate' => 'Bank Solvency Certificate',
                            'hotel_booking_copy' => 'Hotel Booking Copy',
                            'air_ticket_booking_copy' => 'Air Ticket Booking Copy',
                            'previous_visa_copy' => 'Previous Visa Copy',
                            'marriage_certificate' => 'Marriage Certificate / Nikahnama',
                            ];
                            @endphp

                            @foreach($fields as $field => $label)
                            @if($doc->$field)
                            @php
                            $ext = strtolower(pathinfo($doc->$field, PATHINFO_EXTENSION));
                            @endphp
                            <div class="col-md-6">
                                <div class="card p-2 border-light shadow-sm h-100">
                                    <p class="mb-2 fw-semibold">{{ $label }}
                                        <span class="badge bg-info text-dark">{{ strtoupper($ext) }}</span>
                                    </p>
                                    @if(in_array($ext, ['jpg','jpeg','png','webp']))
                                    <img src="{{ asset('storage/'.$doc->$field) }}" alt="{{ $label }}"
                                        class="img-fluid rounded" style="max-height:180px; object-fit:cover;">
                                    @elseif($ext === 'pdf')
                                    <a href="{{ asset('storage/'.$doc->$field) }}" target="_blank"
                                        class="btn btn-outline-primary btn-sm w-100">View PDF</a>
                                    @else
                                    <a href="{{ asset('storage/'.$doc->$field) }}" target="_blank"
                                        class="btn btn-outline-secondary btn-sm w-100">View File</a>
                                    @endif
                                </div>
                            </div>
                            @endif
                            @endforeach
                            @endforeach
                        </div>
                        @else
                        <p class="text-muted">No documents uploaded.</p>
                        @endif

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary btn-sm">Close</button>
                    </div>
                </div>
            </div>
        </div>



        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="mt-4 d-flex justify-content-center">
        {{ $applicants->links('pagination::bootstrap-5') }}
    </div>
    @else
    <div class="alert alert-danger text-center">No applicants found.</div>
    @endif
</div>
@endsection

@push('backend_js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

<script>
    // Delete confirmation
    document.querySelectorAll('.delete-applicant-form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Are you sure?',
                text: "This applicant will be permanently deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) form.submit();
            });
        });
    });

    // Toastr for session success
    @if(session('success'))
        toastr.success("{{ session('success') }}", 'Success', {timeOut: 2500, progressBar: true});
    @endif
</script>
@endpush