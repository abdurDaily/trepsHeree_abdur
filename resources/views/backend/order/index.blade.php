@extends('backend.layouts')

@push('backend_css')
    <style>
        .filter-btn {
            transition: all 0.3s ease;
            font-weight: 500;
            min-width: 90px;
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .filter-btn.active {
            color: #fff !important;
        }

        .filter-btn.active.btn-outline-primary {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .filter-btn.active.btn-outline-warning {
            background-color: #ffc107;
            border-color: #ffc107;
            color: #000;
        }

        .filter-btn.active.btn-outline-success {
            background-color: #198754;
            border-color: #198754;
        }
    </style>
@endpush

@section('backend_contains')
    <div class="container pb-4">
        <h2 class="mb-4">Orders</h2>

        @can('create order')


            {{-- Flash Message --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Filter Buttons --}}
            <div class="mb-3 d-flex gap-2">
                <button class="btn btn-sm btn-outline-primary filter-btn rounded-pill active" data-filter="all">All</button>
                <button class="btn btn-sm btn-outline-warning filter-btn rounded-pill" data-filter="pending">Pending</button>
                <button class="btn btn-sm btn-outline-success filter-btn rounded-pill" data-filter="success">Success</button>
            </div>

            {{-- Search --}}
            <div class="mb-3 position-relative">
                <input type="text" id="order-search" class="form-control"
                    placeholder="Search by Order ID, Name, Phone, or Email">
                <div id="search-results" class="list-group position-absolute w-100 shadow-sm"
                    style="z-index: 1000; display: none;"></div>
            </div>

            {{-- Orders Table --}}
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Remark</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="orders-table-body">
                        @forelse ($orders as $key => $order)
                            <tr>
                                <td>{{ $orders->firstItem() + $key }}</td>
                                <td>{{ $order->unique_id }}</td>
                                <td>{{ $order->name }}</td>
                                <td>{{ $order->phone }}</td>
                                <td>{{ $order->email }}</td>
                                <td>৳ {{ number_format($order->total, 2) }}</td>
                                <td class="status-text">
                                    <span>{{ $order->status ? 'Success' : 'Pending' }}</span>
                                </td>
                                <td class="remark-text" data-id="{{ $order->unique_id }}">
                                    {{ $order->remark ?? '-' }}
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        {{-- Status Toggle --}}
                                        <div class="form-check form-switch">
                                            <input type="checkbox" class="form-check-input status-toggle"
                                                data-id="{{ $order->unique_id }}" {{ $order->status ? 'checked' : '' }}>
                                            <label
                                                class="form-check-label">{{ $order->status ? 'Success' : 'Pending' }}</label>
                                        </div>

                                        {{-- Edit Remark Button --}}
                                        <button class="btn btn-warning btn-sm edit-remark-btn"
                                            data-id="{{ $order->unique_id }}" data-remark="{{ $order->remark }}">
                                            Remark
                                        </button>

                                        {{-- View Button --}}
                                        <a href="{{ route('dashboard.orders.show', $order->unique_id) }}"
                                            class="btn btn-sm btn-primary">View</a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="text-center alert alert-danger">No Order Found!</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-center">
                {{ $orders->onEachSide(1)->links('vendor.pagination.bootstrap-5') }}
            </div>
        @else
            <p class="text-danger text-center">sorry you don't have any right to acess the page</p>
        @endcan


</div>

{{-- Remark Modal --}}
<div class="modal fade" id="remarkModal" tabindex="-1" aria-labelledby="remarkModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="remarkForm">
            @csrf
            <input type="hidden" id="remarkUniqueId" name="unique_id">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="remarkModalLabel">Edit Remark</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <textarea name="remark" id="remarkText" class="form-control" rows="4" placeholder="Enter remark here..."></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-success">Save Remark</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('backend_js')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(function() {
        const $input = $('#order-search');
        const $results = $('#search-results');

        // -------------------- FILTER BUTTONS --------------------
        $(document).on('click', '.filter-btn', function() {
            const filter = $(this).data('filter');
            $('.filter-btn').removeClass('active');
            $(this).addClass('active');

            $('#orders-table-body tr').each(function() {
                const status = $(this).find('td.status-text').text().trim().toLowerCase();
                if (filter === 'all' || status === filter) {
                    $(this).show();
                } else {
                    $(this).hide();
                }
            });
        });

        // -------------------- AJAX SEARCH --------------------
        $input.on('keyup', function() {
            const query = $(this).val().trim();
            if (!query) {
                $results.hide().empty();
                return;
            }

            $.ajax({
                url: "{{ route('dashboard.orders.search.ajax') }}",
                method: "GET",
                data: {
                    query
                },
                success: function(data) {
                    $results.empty().show();
                    if (data.length) {
                        data.forEach(order => {
                            $results.append(`
                            <a href="/dashboard/orders/${order.unique_id}" 
                               class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                               style="background: #fff; color: #333; text-decoration: none;">
                                <div><strong>${order.unique_id}</strong> - ${order.name}</div>
                                <small>${order.phone}</small>
                            </a>`);
                        });
                    } else {
                        $results.append(
                            `<div class="list-group-item">No results found</div>`);
                    }
                }
            });
        });

        $(document).on('click', '#search-results a', function(e) {
            e.preventDefault();
            window.location.href = $(this).attr('href');
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('#order-search, #search-results').length) {
                $results.hide();
            }
        });

        // -------------------- STATUS TOGGLE --------------------
        $(document).on('change', '.status-toggle', function() {
            let $this = $(this);
            let uniqueId = $this.data('id');
            let status = $this.is(':checked') ? 1 : 0;
            $this.prop('checked', !status); // revert until confirmed

            Swal.fire({
                title: 'Are you sure?',
                text: "Change order status?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post("{{ route('dashboard.orders.update-status') }}", {
                        _token: "{{ csrf_token() }}",
                        unique_id: uniqueId,
                        status
                    }, function(resp) {
                        if (resp.success) {
                            Swal.fire('Updated!', 'Status updated.', 'success').then(
                                () => {
                                    location.reload();
                                });
                        } else {
                            Swal.fire('Error!', 'Failed to update status.', 'error');
                        }
                    });
                }
            });
        });

        // -------------------- EDIT REMARK --------------------
        $(document).on('click', '.edit-remark-btn', function() {
            let remark = $(this).data('remark') || '';
            let uniqueId = $(this).data('id');

            $('#remarkText').val(remark);
            $('#remarkUniqueId').val(uniqueId);

            new bootstrap.Modal(document.getElementById('remarkModal')).show();
        });

        $('#remarkForm').on('submit', function(e) {
            e.preventDefault();
            let remark = $('#remarkText').val();
            let uniqueId = $('#remarkUniqueId').val();

            $.post("{{ route('dashboard.orders.update-remark') }}", {
                _token: "{{ csrf_token() }}",
                unique_id: uniqueId,
                remark: remark
            }, function(resp) {
                if (resp.success) {
                    // Update only the row's remark text
                    $('.remark-text[data-id="' + uniqueId + '"]').text(remark || '-');
                    Swal.fire('Updated!', 'Remark updated successfully.', 'success');
                    bootstrap.Modal.getInstance(document.getElementById('remarkModal')).hide();
                } else {
                    Swal.fire('Error!', 'Failed to update remark.', 'error');
                }
            });
        });
    });
</script>
@endpush
