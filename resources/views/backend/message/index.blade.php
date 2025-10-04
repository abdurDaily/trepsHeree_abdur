@extends('backend.layouts')
@push('backend_css')
    <style>
        .filter-btn {
            font-weight: 500;
            min-width: 130px;
            border-radius: 50px;
            transition: all 0.3s ease;
            padding: 0.5rem 1.2rem;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .filter-btn.active {
            background: #0d6efd;
            /* Bootstrap primary */
            color: #fff;
            border: 1px solid #0d6efd;
        }

        .filter-btn.active.btn-danger {
            background: #dc3545;
            color: #fff;
            border: 1px solid #dc3545;
        }

        .filter-btn.active.btn-success {
            background: #198754;
            color: #fff;
            border: 1px solid #198754;
        }
    </style>
@endpush
@section('backend_contains')
    <div class="container pb-5">
        <h2 class="mb-4 text-center">User Messages</h2>

        {{-- Search & Filter --}}

        @can('edit user message')
       
        <div class="d-flex flex-column flex-md-row justify-content-between mb-4 gap-2">

            {{-- Search Form --}}
            <form action="{{ route('dashboard.messages.index') }}" method="GET" class="flex-grow-1">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Search messages..."
                        value="{{ request('search') }}">
                    <button class="btn btn-primary" type="submit">Search</button>
                </div>
            </form>

            {{-- Filter Buttons --}}
            <div class="d-flex flex-shrink-0 gap-2 mb-4">
                <form action="{{ route('dashboard.messages.index') }}" method="GET">
                    <button type="submit" class="btn filter-btn {{ request('filter') === null ? 'active' : '' }}">
                        All Messages
                    </button>
                </form>

                <form action="{{ route('dashboard.messages.index') }}" method="GET">
                    <input type="hidden" name="filter" value="unread">
                    <button type="submit" class="btn filter-btn {{ request('filter') === 'unread' ? 'active' : '' }}">
                        Unread Messages
                    </button>
                </form>

                <form action="{{ route('dashboard.messages.index') }}" method="GET">
                    <input type="hidden" name="filter" value="read">
                    <button type="submit" class="btn filter-btn {{ request('filter') === 'read' ? 'active' : '' }}">
                        Read Messages
                    </button>
                </form>
            </div>


        </div>

        @if ($messages->count())
            <div class="row g-4">
                @foreach ($messages as $key => $message)
                    @php
                        $is_read = !empty($message->remark);
                    @endphp

                    <div class="col-12">
                        <div class="card shadow-sm border {{ $is_read ? 'border-success' : 'border-primary' }} rounded-3">
                            <div class="card-body d-flex flex-column flex-md-row justify-content-between gap-3">

                                {{-- Message Details --}}
                                <div class="flex-grow-1">
                                    <h5 class="card-title mb-3 d-flex align-items-center flex-wrap">
                                        #{{ $messages->firstItem() + $key }} - {{ $message->name }}
                                        @if (!$is_read)
                                            <span class="badge bg-primary ms-2">New</span>
                                        @else
                                            <iconify-icon icon="mdi:check-circle" width="20" height="20"
                                                class="text-success ms-2">
                                            </iconify-icon>
                                        @endif
                                    </h5>

                                    <div class="mb-2">
                                        <p class="mb-1"><strong>Email:</strong> {{ $message->email }}</p>
                                        <p class="mb-1"><strong>Phone:</strong> {{ $message->phone ?? 'N/A' }}</p>
                                        <p class="mb-1"><strong>Message:</strong> {{ $message->message }}</p>
                                    </div>

                                    {{-- Remark --}}
                                    <div class="mb-2">
                                        <p class="mb-1"><strong>Remark:</strong></p>
                                        <form action="{{ route('dashboard.messages.remark', $message->id) }}"
                                            method="POST" class="d-flex gap-2 align-items-start">
                                            @csrf
                                            <textarea name="remark" class="form-control form-control-sm rounded-2 shadow-sm flex-grow-1" placeholder="Add remark"
                                                rows="3"
                                                style="resize: vertical; padding: 8px; border: 1px solid #ced4da; transition: border-color 0.3s, box-shadow 0.3s;"
                                                onfocus="this.style.borderColor='#facc15'; this.style.boxShadow='0 0 0 2px rgba(250, 204, 21, 0.25)';"
                                                onblur="this.style.borderColor='#ced4da'; this.style.boxShadow='none';">{{ $message->remark }}</textarea>
                                            <button type="submit" class="btn btn-secondary btn-sm">Save</button>
                                        </form>
                                    </div>

                                    <small
                                        class="text-muted d-block mt-2">{{ $message->created_at->format('d M Y, h:i A') }}</small>
                                </div>

                                {{-- Actions --}}
                                <div class="d-flex flex-column flex-shrink-0 gap-2 align-items-center">
                                    {{-- Delete Message --}}
                                    @role('admin')
                                        <form action="{{ route('dashboard.messages.destroy', $message->id) }}" method="POST"
                                            class="delete-message-form w-100">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="btn btn-danger btn-sm d-flex justify-content-center align-items-center"
                                                title="Delete">
                                                <iconify-icon icon="mdi:delete" width="20" height="20"></iconify-icon>
                                            </button>
                                        </form>
                                    @endrole
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-4 d-flex justify-content-center">
                {{ $messages->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-danger text-center">No messages found.</div>
        @endif

         @else
            <p class="text-danger text-center">sorry you don't have any right to acess the page</p>
        @endcan
    </div>
@endsection

@push('backend_js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.iconify.design/2/2.2.1/iconify.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />

    <script>
        // Delete confirmation
        document.querySelectorAll('.delete-message-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Are you sure?',
                    text: "This message will be permanently deleted!",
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
        @if (session('success'))
            toastr.success("{{ session('success') }}", 'Success', {
                timeOut: 2500,
                progressBar: true
            });
        @endif
    </script>
@endpush
