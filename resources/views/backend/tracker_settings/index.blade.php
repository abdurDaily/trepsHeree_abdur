@extends('backend.layouts')

@section('backend_contains')
<div class="container pb-4">
    <form action="{{ route('dashboard.footer.tracker.settings.update') }}" method="POST">
        @csrf

        {{-- GOOGLE TAG MANAGER --}}
        <div class="card mb-4 shadow-sm border-0 rounded-4">
            <div class="card-header bg-light fw-bold">Google Tag Manager</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Google Tag Manager ID</label>
                    <input type="text" name="google_tag_manager_id" 
                           value="{{ old('google_tag_manager_id', $tracker->google_tag_manager_id ?? '') }}" 
                           class="form-control">
                </div>
                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Update GTM</button>
                </div>
            </div>
        </div>

        {{-- FACEBOOK SETTINGS --}}
        <div class="card mb-4 shadow-sm border-0 rounded-4">
            <div class="card-header bg-light fw-bold">Facebook Settings</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Facebook Dataset ID</label>
                    <input type="text" name="fb_dataset_id" 
                           value="{{ old('fb_dataset_id', $tracker->fb_dataset_id ?? '') }}" 
                           class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Facebook Access Token</label>
                    <textarea name="fb_access_token" class="form-control" rows="3">{{ old('fb_access_token', $tracker->fb_access_token ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">Facebook Catalog</label>
                    <input type="text" name="fb_catalog" 
                           value="{{ old('fb_catalog', $tracker->fb_catalog ?? '') }}" 
                           class="form-control">
                </div>
                <div class="mb-3">
                    <label class="form-label">Facebook Test Event</label>
                    <textarea name="fb_test_event" class="form-control" rows="3">{{ old('fb_test_event', $tracker->fb_test_event ?? '') }}</textarea>
                </div>
                <div class="text-end mt-2">
                    <button type="submit" class="btn btn-primary">Update Facebook Settings</button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('backend_css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css"/>
@endpush

@push('backend_js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    // Toastr Notifications
    @if(session('success'))
        toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right", "timeOut": "3000" };
        toastr.success("{{ session('success') }}");
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            toastr.options = { "closeButton": true, "progressBar": true, "positionClass": "toast-top-right", "timeOut": "5000" };
            toastr.error("{{ $error }}");
        @endforeach
    @endif
</script>
@endpush
