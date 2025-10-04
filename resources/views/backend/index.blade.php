@extends('backend.layouts')

@push('backend_css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    <style>
        /* General Cards */
        .profile-card,
        .stats-card,
        .chart-card {
            border-radius: 1rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            background-color: #fff;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* Stats Cards */
        .stats-card {
            text-align: center;
        }

        .stats-card h6 {
            font-weight: 500;
            color: #777;
        }

        .stats-card h3 {
            margin-top: 0.5rem;
            font-weight: 700;
        }

        /* Forms & Inputs */
        .form-control {
            border-radius: 0.5rem;
            border: 1px solid #ced4da;
        }

        /* Documents Grid */
        .doc-card {
            border-radius: 0.8rem;
            border: 1px solid #dee2e6;
            padding: 1rem;
            transition: transform 0.2s, box-shadow 0.2s;
            background-color: #f8f9fa;
        }

        .doc-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.15);
        }

        .doc-card input[type=file] {
            margin-top: 0.5rem;
        }

        .file-preview img {
            max-width: 100%;
            max-height: 150px;
            margin-top: 0.5rem;
            border-radius: 0.5rem;
        }

        .file-preview a.btn {
            margin-top: 0.5rem;
            display: inline-block;
        }

        /* Responsive Grid & Accordion */
        .desktop-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
        }

        @media (max-width: 768px) {
            .desktop-grid {
                display: none;
            }

            .mobile-accordion {
                display: block;
            }
        }

        @media (min-width: 769px) {
            .mobile-accordion {
                display: none;
            }
        }

        /* Mobile Accordion */
        .accordion-button {
            cursor: pointer;
        }

        /* Remark Card */
        .remark-card {
            border-radius: 0.8rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
            background-color: #e9f7ef;
            border-left: 5px solid #28a745;
        }
    </style>
@endpush

@section('backend_contains')
    <div class="container-fluid pb-4">

        {{-- Admin Stats --}}
        @role('admin')
            <div class="row g-3 mb-4">
                @php
                    $statColors = ['primary', 'success', 'warning', 'danger'];
                    $statRoutes = [
                        route('dashboard.blogs.show'),
                        route('dashboard.messages.index'),
                        route('dashboard.orders.index'),
                        route('dashboard.visa.show'),
                    ];
                    $statTitles = ['Blogs', 'Messages', 'Orders', 'New Visa Applicants'];
                @endphp
                @foreach (['blogs', 'messages', 'orders', 'visaApplicants'] as $index => $key)
                    <div class="col-md-3">
                        <div class="stats-card">
                            <h6>{{ $statTitles[$index] }}</h6>
                            <h3 class="text-{{ $statColors[$index] }}">{{ $stats[$key] }}</h3>
                            <a href="{{ $statRoutes[$index] }}" class="small text-decoration-none">Manage</a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="chart-card">
                        <h5 class="mb-4">Monthly Dashboard Overview</h5>
                        <canvas id="dashboardChart" height="120"></canvas>
                    </div>
                </div>
            </div>
        @endrole

        {{-- Remark Section --}}
        @if (Auth::user()->auth_status == 0)
            <div class="row mb-3 card p-3">
                <div class="col-md-4 profile-label">Remark:</div>
                <div class="col-md-8">
                    <b class="text-success">{{ Auth::user()->remark ?? 'N/A' }}</b>
                </div>
            </div>
        @endif


        {{-- Documents Upload for Users with status 0 --}}
        @if (Auth::user()->auth_status == 0)
            @php
                $docFields = [
                    'passport_scanned_copy' => 'Passport Scanned Copy',
                    'bank_statement' => 'Bank Statement',
                    'bank_solvency_certificate' => 'Bank Solvency Certificate',
                    'hotel_booking_copy' => 'Hotel Booking Copy',
                    'air_ticket_booking_copy' => 'Air Ticket Booking Copy',
                    'previous_visa_copy' => 'Previous Visa Copy',
                    'marriage_certificate' => 'Marriage Certificate / Nikahnama',
                ];
            @endphp

            <div class="profile-card">
                <h5 class="mb-4">Upload Your Documents </h5>

                {{-- Desktop Grid --}}
                <form action="{{ route('dashboard.home.updateDocuments') }}" method="POST" enctype="multipart/form-data"
                    class="desktop-grid">
                    @csrf
                    @foreach ($docFields as $field => $label)
                        <div class="doc-card">
                            <h6>{{ $label }}</h6>
                            <input type="file" name="{{ $field }}" class="form-control document-input"
                                data-preview-target="preview-{{ $field }}">

                            {{-- Display error for this field --}}
                            @error($field)
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror

                            <div class="file-preview" id="preview-{{ $field }}">
                                @if ($documents && $documents->$field)
                                    @php $ext = pathinfo($documents->$field, PATHINFO_EXTENSION); @endphp
                                    @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']))
                                        <img src="{{ asset('storage/' . $documents->$field) }}" alt="{{ $label }}">
                                    @elseif(strtolower($ext) == 'pdf')
                                        <a href="{{ asset('storage/' . $documents->$field) }}" target="_blank"
                                            class="btn btn-outline-primary btn-sm">View PDF</a>
                                    @else
                                        <a href="{{ asset('storage/' . $documents->$field) }}" target="_blank"
                                            class="btn btn-outline-secondary btn-sm">View File</a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <div class="col-12 text-end mt-3">
                        <button type="submit" class="btn btn-primary">Update Documents</button>
                    </div>
                </form>

                {{-- Mobile Accordion --}}
                <div class="mobile-accordion">
                    <form action="{{ route('dashboard.home.updateDocuments') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="accordion" id="docAccordion">
                            @foreach ($docFields as $field => $label)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="heading-{{ $field }}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapse-{{ $field }}">
                                            {{ $label }}
                                        </button>
                                    </h2>
                                    <div id="collapse-{{ $field }}" class="accordion-collapse collapse"
                                        data-bs-parent="#docAccordion">
                                        <div class="accordion-body">
                                            <input type="file" name="{{ $field }}"
                                                class="form-control document-input"
                                                data-preview-target="preview-{{ $field }}">

                                            {{-- Display validation error --}}
                                            @error($field)
                                                <span class="text-danger small">{{ $message }}</span>
                                            @enderror

                                            <div class="file-preview" id="preview-{{ $field }}">
                                                @if ($documents && $documents->$field)
                                                    @php $ext = pathinfo($documents->$field, PATHINFO_EXTENSION); @endphp
                                                    @if (in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp']))
                                                        <img src="{{ asset('storage/' . $documents->$field) }}"
                                                            alt="{{ $label }}">
                                                    @elseif(strtolower($ext) == 'pdf')
                                                        <a href="{{ asset('storage/' . $documents->$field) }}"
                                                            target="_blank" class="btn btn-outline-primary btn-sm">View
                                                            PDF</a>
                                                    @else
                                                        <a href="{{ asset('storage/' . $documents->$field) }}"
                                                            target="_blank" class="btn btn-outline-secondary btn-sm">View
                                                            File</a>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                        <div class="text-end mt-3">
                            <button type="submit" class="btn btn-primary">Update Documents</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
@endsection

@push('backend_js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>

    <script>
        @if (session('success'))
            toastr.success("{{ session('success') }}", '', {
                positionClass: 'toast-top-right',
                timeOut: 3000
            });
        @endif

        // Live file preview
        document.querySelectorAll('.document-input').forEach(input => {
            input.addEventListener('change', function() {
                const previewId = this.dataset.previewTarget;
                const preview = document.getElementById(previewId);
                preview.innerHTML = '';
                const file = this.files[0];
                if (!file) return;

                const ext = file.name.split('.').pop().toLowerCase();
                if (['jpg', 'jpeg', 'png', 'webp'].includes(ext)) {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    preview.appendChild(img);
                } else if (ext === 'pdf') {
                    const a = document.createElement('a');
                    a.href = URL.createObjectURL(file);
                    a.target = '_blank';
                    a.className = 'btn btn-outline-primary btn-sm mt-2';
                    a.innerText = 'View PDF';
                    preview.appendChild(a);
                } else {
                    const a = document.createElement('a');
                    a.href = URL.createObjectURL(file);
                    a.target = '_blank';
                    a.className = 'btn btn-outline-secondary btn-sm mt-2';
                    a.innerText = 'View File';
                    preview.appendChild(a);
                }
            });
        });

        // Dashboard Chart (for admin)
        @role('admin')
            const ctx = document.getElementById('dashboardChart').getContext('2d');
            const dashboardChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
                    datasets: [{
                            label: 'Orders',
                            data: @json($ordersData),
                            backgroundColor: 'rgba(255,206,86,0.8)',
                            borderColor: 'rgba(255,206,86,1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Blogs',
                            data: @json($blogsData),
                            backgroundColor: 'rgba(54,162,235,0.8)',
                            borderColor: 'rgba(54,162,235,1)',
                            borderWidth: 1
                        },
                        {
                            label: 'Messages',
                            data: @json($messagesData),
                            backgroundColor: 'rgba(75,192,192,0.8)',
                            borderColor: 'rgba(75,192,192,1)',
                            borderWidth: 1
                        },
                        {
                            label: 'New Visa Applicants',
                            data: @json($visaApplicantsData),
                            backgroundColor: 'rgba(255,99,132,0.8)',
                            borderColor: 'rgba(255,99,132,1)',
                            borderWidth: 1
                        }
                    ]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top'
                        },
                        title: {
                            display: true,
                            text: 'Monthly Dashboard Overview'
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        },
                        datalabels: {
                            color: '#000',
                            anchor: 'end',
                            align: 'end',
                            font: {
                                weight: 'bold'
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    },
                    scales: {
                        x: {
                            stacked: false,
                            grid: {
                                display: false
                            },
                            categoryPercentage: 0.6,
                            barPercentage: 0.8
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            },
                            stacked: false
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        @endrole
    </script>
@endpush
