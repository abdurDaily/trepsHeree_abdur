@extends('backend.layouts')

@section('backend_contains')
    <div class="container pb-3">
        <h4 class="mb-4">Blog List</h4>

        <div class="row g-4">
            @forelse($blogs as $blog)
                <div class="col-md-4">
                    <div class="card shadow-sm h-100">
                        <img src="{{ $blog->image ? asset('uploads/blogs/' . $blog->image) : asset('images/upload.webp') }}"
                            class="card-img-top" alt="{{ $blog->title }}"
                            style="height:200px; object-fit:cover; cursor:pointer;">

                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ \Illuminate\Support\Str::limit($blog->title, 30, '...') }}</h5>
                            <p class="card-text mb-1"><strong>Category:</strong> {{ $blog->category?->name ?? 'N/A' }}</p>
                            <p class="card-text mb-2"><strong>Author:</strong> {{ $blog->author_name }}</p>

                            <div class="mt-auto d-flex justify-content-between flex-wrap gap-2">
                                @role(['editor', 'admin'])
                                    <a href="{{ route('dashboard.blogs.edit', $blog->id) }}"
                                        class="btn btn-warning btn-sm">Edit</a>
                                @endrole

                                @role(['admin', 'manager'])
                                    <button class="btn btn-danger btn-sm deleteBtn"
                                        data-id="{{ $blog->id }}">Delete</button>
                                @endrole

                                <button class="btn btn-info btn-sm viewDetailsBtn" data-title="{{ $blog->title }}"
                                    data-category="{{ $blog->category?->name ?? 'N/A' }}"
                                    data-author="{{ $blog->author_name }}" data-content="{{ $blog->content }}"
                                    data-image="{{ $blog->image ? asset('uploads/blogs/' . $blog->image) : asset('images/upload.webp') }}">
                                    View Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 alert alert-danger text-center">
                    <p class="m-0">No blogs found.</p>
                </div>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $blogs->links('pagination::bootstrap-5') }}
        </div>
    </div>

    {{-- Blog Details Modal --}}
    <div class="modal fade" id="detailsModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="detailsTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <img id="detailsImage" src="" class="img-fluid rounded mb-3"
                        style="width:100%; max-height:300px; object-fit:cover;">
                    <p><strong>Category:</strong> <span id="detailsCategory"></span></p>
                    <p><strong>Author:</strong> <span id="detailsAuthor"></span></p>
                    <hr>
                    <div id="detailsContent"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('backend_js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
$(document).ready(function(){

    // Open Details Modal
    $(document).on('click', '.viewDetailsBtn', function(){
        const btn = $(this);
        $('#detailsTitle').text(btn.data('title'));
        $('#detailsCategory').text(btn.data('category'));
        $('#detailsAuthor').text(btn.data('author'));
        $('#detailsImage').attr('src', btn.data('image'));
        $('#detailsContent').html(btn.data('content')); // content may contain HTML
        new bootstrap.Modal(document.getElementById('detailsModal')).show();
    });

    // Delete Blog via SweetAlert
    $(document).on('click', '.deleteBtn', function(){
        let id = $(this).data('id');

        Swal.fire({
            title: 'Are you sure?',
            text: "This action cannot be undone!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!',
            reverseButtons: true
        }).then((result) => {
            if(result.isConfirmed){
                $.ajax({
                    url: "/dashboard/blogs/" + id,
                    type: "DELETE",
                    data: {_token: "{{ csrf_token() }}"},
                    success: function(res){
                        if(res.success){
                            Swal.fire(
                                'Deleted!',
                                'Blog has been deleted.',
                                'success'
                            ).then(()=> location.reload());
                        } else {
                            Swal.fire('Error', 'Failed to delete blog.', 'error');
                        }
                    },
                    error: function(){
                        Swal.fire('Error', 'Something went wrong!', 'error');
                    }
                });
            }
        });
    });

});
</script>
@endpush

