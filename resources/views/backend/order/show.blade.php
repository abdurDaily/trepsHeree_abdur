@extends('backend.layouts')

@push('backend_css')
<style>
    .remark-area {
        width: 100%;
        min-height: 100px;
    }
</style>
@endpush

@section('backend_contains')
<div class="container pb-5">
    <h2 class="mb-4">Order Details - {{ $order->unique_id }}</h2>

    {{-- Customer Information --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">Customer Information</div>
        <div class="card-body">
            <p class="mt-3"><strong>Name:</strong> {{ $order->name }}</p>
            <p><strong>Email:</strong> {{ $order->email }}</p>
            <p><strong>Phone:</strong> {{ $order->phone }}</p>
            <p><strong>Address:</strong> {{ $order->address }}, {{ $order->city }}</p>
        </div>
    </div>

    {{-- Order Information --}}
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">Order Information</div>
        <div class="card-body">
            <p class="mt-3"><strong>Unique ID:</strong> {{ $order->unique_id }}</p>
            <p><strong>Total:</strong> ৳ {{ number_format($order->total, 2) }}</p>
            
            <p>
                <strong>Status:</strong>
                <span class="badge {{ $order->status ? 'bg-success' : 'bg-warning' }}">
                    {{ $order->status ? 'Success' : 'Pending' }}
                </span>
            </p>

            {{-- Display Remark --}}
            <p><strong>Remark:</strong> <span id="orderRemark">{{ $order->remark ?? '-' }}</span></p>
            <button id="editRemarkBtn" class="btn btn-warning btn-sm mt-2">Edit Remark</button>

            <p class="mt-3"><strong>Created At:</strong> {{ $order->created_at->format('d M, Y h:i A') }}</p>
        </div>
    </div>

    <a href="{{ route('dashboard.orders.index') }}" class="btn btn-secondary">Back to Orders</a>
</div>

{{-- Remark Modal --}}
<div class="modal fade" id="remarkModal" tabindex="-1" aria-labelledby="remarkModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form id="remarkForm">
            @csrf
            <input type="hidden" name="unique_id" value="{{ $order->unique_id }}">
            <div class="modal-content">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title" id="remarkModalLabel">Edit Remark</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <textarea name="remark" id="remarkText" class="form-control remark-area" placeholder="Enter remark here...">{{ $order->remark }}</textarea>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
    // Open modal on button click
    $('#editRemarkBtn').on('click', function() {
        new bootstrap.Modal(document.getElementById('remarkModal')).show();
    });

    // Submit remark form via AJAX
    $('#remarkForm').on('submit', function(e) {
        e.preventDefault();
        let remark = $('#remarkText').val();
        let uniqueId = "{{ $order->unique_id }}";

        $.post("{{ route('dashboard.orders.update-remark') }}", {
            _token: "{{ csrf_token() }}",
            unique_id: uniqueId,
            remark: remark
        }, function(resp) {
            if (resp.success) {
                $('#orderRemark').text(remark || '-');
                Swal.fire('Updated!', 'Remark has been updated.', 'success');
                bootstrap.Modal.getInstance(document.getElementById('remarkModal')).hide();
            } else {
                Swal.fire('Error!', 'Failed to update remark.', 'error');
            }
        });
    });
});
</script>
@endpush
