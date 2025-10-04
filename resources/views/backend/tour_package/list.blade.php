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

        @forelse ($packages as $package)
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100">

                    {{-- Featured Image --}}
                    @if ($package->featured_img_path)
                        <img src="{{ asset($package->featured_img_path) }}" alt="{{ $package->featured_img_alt ?? '' }}"
                             class="card-img-top" style="height:200px; object-fit:cover;">
                    @endif

                    <div class="card-body d-flex flex-column">

                        {{-- Header --}}
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h5 class="card-title mb-0">{{ $package->title }}</h5>
                            @if ($package->is_featured)
                                <span class="badge bg-warning text-dark">Featured</span>
                            @endif
                        </div>

                        {{-- Prices --}}
                        <p class="mb-1"><strong>Regular Price:</strong> ${{ $package->regular_price }}</p>
                        @if ($package->sale_price)
                            <p class="mb-1"><strong>Sale Price:</strong> ${{ $package->sale_price }}</p>
                        @endif

                        {{-- Duration & Location --}}
                        <p class="mb-1"><strong>Duration:</strong> {{ $package->duration?->name ?? '-' }}</p>
                        <p class="mb-1"><strong>Location:</strong> {{ $package->location }}</p>

                        {{-- Status Toggle --}}
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input status-switch" type="checkbox" role="switch"
                                   data-id="{{ $package->id }}" id="statusSwitch{{ $package->id }}"
                                   {{ $package->status ? 'checked' : '' }}>
                            <label class="form-check-label" for="statusSwitch{{ $package->id }}">
                                {{ $package->status ? 'Active' : 'Inactive' }}
                            </label>
                        </div>

                        {{-- Overview --}}
                        <p class="mb-1"><strong>Overview:</strong> {{ Str::limit($package->package_overview, 80, '...') }}</p>

                        {{-- Actions --}}
                        <div class="mt-auto d-flex justify-content-between gap-2 flex-wrap">
                            {{-- View --}}
                            <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                    data-bs-target="#viewPackageModal{{ $package->id }}">
                                <span class="iconify" data-icon="akar-icons:eye"></span> Description
                            </button>

                            @role(['editor','admin'])
                            {{-- Edit --}}
                            <a href="{{ route('dashboard.tour_package.edit', $package->id) }}" class="btn btn-sm btn-warning">
                                <span class="iconify" data-icon="akar-icons:edit"></span> Edit
                            </a>
                            @endrole

                            @role(['admin'])
                            {{-- Delete --}}
                            <form action="{{ route('dashboard.tour_package.destroy', $package->id) }}" method="POST" class="d-inline delete-form">
                                @csrf
                                @method('DELETE')
                                <button type="button" class="btn btn-sm btn-danger btn-delete">
                                    <span class="iconify" data-icon="akar-icons:trash"></span> Delete
                                </button>
                            </form>
                            @endrole
                        </div>

                    </div>
                </div>
            </div>

            {{-- Modal --}}
            <div class="modal fade" id="viewPackageModal{{ $package->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header ">
                            <h5 class="modal-title">{{ $package->title }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            {{-- Package Description --}}
                            {!! convertOEmbedToIframe($package->package_description) !!}

                            {{-- Inclusions --}}
                            @php
                                $inclusions = $package->inclusions ? json_decode($package->inclusions, true) : [];
                            @endphp
                            @if(count($inclusions))
                                <h6 class="mt-3">Inclusions:</h6>
                                <ul>
                                    @foreach ($inclusions as $inc)
                                        <li>{{ $inc }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            {{-- Exclusions --}}
                            @php
                                $exclusions = $package->exclusions ? json_decode($package->exclusions, true) : [];
                            @endphp
                            @if(count($exclusions))
                                <h6 class="mt-3">Exclusions:</h6>
                                <ul>
                                    @foreach ($exclusions as $exc)
                                        <li>{{ $exc }}</li>
                                    @endforeach
                                </ul>
                            @endif

                            {{-- Additional Images --}}
                            @php
                                $additionalImages = $package->additional_images ? json_decode($package->additional_images, true) : [];
                            @endphp
                            @if(count($additionalImages))
                                <h6 class="mt-3">Gallery:</h6>
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach ($additionalImages as $img)
                                        <img src="{{ asset($img) }}" alt="Additional Image" class="img-thumbnail" style="width:80px; height:80px; object-fit:cover;">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>

        @empty
            <div class="alert alert-danger text-center">
                No package found.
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
<script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // Status Toggle AJAX
    document.querySelectorAll('.status-switch').forEach(function(switchEl) {
        switchEl.addEventListener('change', function() {
            const packageId = this.dataset.id;
            const status = this.checked ? 1 : 0;
            const label = this.nextElementSibling;

            fetch("{{ route('dashboard.tour_package.toggleStatus') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ id: packageId, status: status })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    label.textContent = status ? 'Active' : 'Inactive';
                    toastr.success(data.message);
                } else {
                    toastr.error('Failed to update status');
                    this.checked = !status;
                }
            })
            .catch(err => {
                console.error(err);
                toastr.error('Something went wrong');
                this.checked = !status;
            });
        });
    });

    // SweetAlert Delete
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
                if(result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });

});
</script>
@endpush
