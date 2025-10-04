@extends('backend.layouts')

@section('backend_contains')
<div class="container py-4">
    <div class="card shadow-sm rounded-4 p-4">

        <h4 class="mb-4">Manage Footer Links</h4>

        <form action="{{ route('dashboard.footer.common.links.update') }}" method="POST">
            @csrf

            <div id="linksWrapper">
                {{-- Existing links --}}
                @if(isset($footerCommonLink->links) && count($footerCommonLink->links) > 0)
                    @foreach($footerCommonLink->links as $index => $link)
                        <div class="row g-2 mb-2 align-items-center link-item">
                            <div class="col-md-5">
                                <input type="text" name="links[{{ $index }}][title]" class="form-control" value="{{ $link['title'] }}" placeholder="Link Title" required>
                            </div>
                            <div class="col-md-5">
                                <input type="url" name="links[{{ $index }}][url]" class="form-control" value="{{ $link['url'] }}" placeholder="https://example.com" required>
                            </div>
                            <div class="col-md-2 text-end">
                                <button type="button" class="btn btn-sm btn-outline-danger delete-link" title="Delete Link">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            <div class="d-flex gap-2 mt-3">
                <button type="button" class="btn btn-primary btn-sm" id="addLinkBtn">
                    <i class="bi bi-plus-circle"></i> Add Link
                </button>
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="bi bi-save"></i> Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('backend_css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<style>
/* Brand colors */
:root {
    --brand-primary: #137092;
    --brand-success: #28a745;
    --brand-danger: #dc3545;
}

/* Buttons */
.btn {
    font-weight: 500;
    border-radius: 6px;
    transition: all 0.2s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(0,0,0,0.15);
}

/* Delete icon button */
.delete-link {
    padding: 0.25rem 0.5rem;
    font-size: 0.9rem;
    border-radius: 50%;
}

.delete-link:hover {
    background-color: var(--brand-danger);
    color: #fff;
}

/* Input focus */
.form-control:focus {
    border-color: var(--brand-primary);
    box-shadow: 0 0 4px rgba(19,112,146,0.3);
}
</style>
@endpush

@push('backend_js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    let linkIndex = $("#linksWrapper .link-item").length || 0;

    // Add new link
    $("#addLinkBtn").click(function() {
        const newLink = `
        <div class="row g-2 mb-2 align-items-center link-item">
            <div class="col-md-5">
                <input type="text" name="links[${linkIndex}][title]" class="form-control" placeholder="Link Title" required>
            </div>
            <div class="col-md-5">
                <input type="url" name="links[${linkIndex}][url]" class="form-control" placeholder="https://example.com" required>
            </div>
            <div class="col-md-2 text-end">
                <button type="button" class="btn btn-sm btn-outline-danger delete-link" title="Delete Link">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        </div>`;
        $("#linksWrapper").append(newLink);
        linkIndex++;
    });

    // Delete link with confirmation
    $(document).on("click", ".delete-link", function() {
        let row = $(this).closest(".link-item");
        Swal.fire({
            title: 'Are you sure?',
            text: "This link will be removed!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if(result.isConfirmed) {
                row.remove();
                Swal.fire('Deleted!', 'Link has been removed.', 'success');
            }
        });
    });

    // Toastr success
    @if(session('success'))
        toastr.options = { closeButton: true, progressBar: true, positionClass: "toast-top-right", timeOut: 5000 };
        toastr.success(@json(session('success')));
    @endif
});
</script>
@endpush
