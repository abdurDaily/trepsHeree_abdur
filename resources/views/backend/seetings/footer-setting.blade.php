@extends('backend.layouts')
@section('backend_contains')
<div class="container">

    <div class="p-4 bg-white  shadow-sm">
        <form action="{{ route('dashboard.footer.social.update') }}" method="POST">
            @csrf
            <h4 class="mb-3">Social Media Links</h4>

            <div class="mb-3 d-flex align-items-center">
                <span class="iconify me-2" data-icon="mdi:facebook" style="font-size: 24px;"></span>
                <input type="text" name="facebook" class="form-control" placeholder="Facebook URL"
                    value="{{ old('facebook', $social->facebook ?? '') }}">
            </div>

            <div class="mb-3 d-flex align-items-center">
                <span class="iconify me-2" data-icon="mdi:twitter" style="font-size: 24px;"></span>
                <input type="text" name="twitter" class="form-control" placeholder="Twitter URL"
                    value="{{ old('twitter', $social->twitter ?? '') }}">
            </div>

            <div class="mb-3 d-flex align-items-center">
                <span class="iconify me-2" data-icon="mdi:instagram" style="font-size: 24px;"></span>
                <input type="text" name="instagram" class="form-control" placeholder="Instagram URL"
                    value="{{ old('instagram', $social->instagram ?? '') }}">
            </div>

            <div class="mb-3 d-flex align-items-center">
                <span class="iconify me-2" data-icon="mdi:linkedin" style="font-size: 24px;"></span>
                <input type="text" name="linkedin" class="form-control" placeholder="LinkedIn URL"
                    value="{{ old('linkedin', $social->linkedin ?? '') }}">
            </div>

            <div class="mb-3 d-flex align-items-center">
                <span class="iconify me-2" data-icon="mdi:youtube" style="font-size: 24px;"></span>
                <input type="text" name="youtube" class="form-control" placeholder="YouTube URL"
                    value="{{ old('youtube', $social->youtube ?? '') }}">
            </div>

            <div class="mb-3 d-flex align-items-center">
                <span class="iconify me-2" data-icon="mdi:pinterest" style="font-size: 24px;"></span>
                <input type="text" name="pinterest" class="form-control" placeholder="Pinterest URL"
                    value="{{ old('pinterest', $social->pinterest ?? '') }}">
            </div>

            <div class="mb-3 d-flex align-items-center">
                <span class="iconify me-2" data-icon="simple-icons:tiktok" style="font-size: 24px;"></span>
                <input type="text" name="tiktok" class="form-control" placeholder="TikTok URL"
                    value="{{ old('tiktok', $social->tiktok ?? '') }}">
            </div>

            <div class="mb-3 d-flex align-items-center">
                <span class="iconify me-2" data-icon="mdi:snapchat" style="font-size: 24px;"></span>
                <input type="text" name="snapchat" class="form-control" placeholder="Snapchat URL"
                    value="{{ old('snapchat', $social->snapchat ?? '') }}">
            </div>

            <div class="mb-3 d-flex align-items-center">
                <span class="iconify me-2" data-icon="mdi:github" style="font-size: 24px;"></span>
                <input type="text" name="github" class="form-control" placeholder="GitHub URL"
                    value="{{ old('github', $social->github ?? '') }}">
            </div>

            <div class="mb-3 d-flex align-items-center">
                <span class="iconify me-2" data-icon="mdi:reddit" style="font-size: 24px;"></span>
                <input type="text" name="reddit" class="form-control" placeholder="Reddit URL"
                    value="{{ old('reddit', $social->reddit ?? '') }}">
            </div>

            <button type="submit" class="btn btn-primary">Save Links</button>
        </form>

    </div>

</div>
@endsection

@push('backend_css')
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
@endpush

@push('backend_js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- Iconify CDN -->
<script src="https://code.iconify.design/3/3.1.0/iconify.min.js"></script>

@if (session('success'))
<script>
    $(function() {
                toastr.options = {
                    "closeButton": true,
                    "progressBar": true,
                    "positionClass": "toast-top-right",
                    "timeOut": "5000"
                };
                toastr.success("{{ session('success') }}");
            });
</script>
@endif
@endpush