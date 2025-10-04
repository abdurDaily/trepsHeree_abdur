 @extends('backend.layouts')

 @section('backend_contains')
     <div class="container pb-4">
         <h1>Terms Condition</h1>

         @if (session('success'))
             <div class="alert alert-success">{{ session('success') }}</div>
         @endif

         @if (session('error'))
             <div class="alert alert-danger">{{ session('error') }}</div>
         @endif

         <form action="{{ route('dashboard.termsCondition.update') }}" method="post" enctype="multipart/form-data">
             @csrf
             @method('PUT')

             <!-- termsCondition Info -->
             <div class="card mb-3 p-3">
                 <div class="mb-3">
                     <label class="form-label">Description</label>
                     <textarea name="description" id="div_editor1">{{ old('description', $termsCondition->description ?? '') }}</textarea>
                 </div>
             </div>

             <!-- SEO Info -->
             <div class="card mb-3 p-3">
                 <h5>SEO Meta Info</h5>
                 <div class="row">
                     <div class="col-lg-6 mb-3">
                         <label for="meta_title" class="form-label">Meta Title</label>
                         <input type="text" name="meta_title" id="meta_title" class="form-control"
                             value="{{ old('meta_title', $termsCondition->meta_title ?? '') }}" maxlength="255">
                     </div>
                     <div class="col-lg-6 mb-3">
                         <label for="meta_keywords" class="form-label">Meta Keywords</label>
                         <input type="text" name="meta_keywords" id="meta_keywords" class="form-control"
                             value="{{ old('meta_keywords', $termsCondition->meta_keywords ?? '') }}" maxlength="255">
                     </div>
                     <div class="col-12 mb-3">
                         <label for="meta_description" class="form-label">Meta Description</label>
                         <textarea name="meta_description" id="meta_description" class="form-control">{{ old('meta_description', $termsCondition->meta_description ?? '') }}</textarea>
                     </div>
                 </div>
             </div>

             <button type="submit" class="btn btn-primary px-5">Save</button>
         </form>
     </div>
 @endsection

 @push('backend_css')
     <link href="https://unpkg.com/filepond/dist/filepond.css" rel="stylesheet">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" />
     <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" />
     <link rel="stylesheet" href="{{ asset('assets/css/rte_theme_default.css') }}" />
 @endpush
 @push('backend_js')
     <script type="text/javascript" src="{{ asset('assets/js/rte.js') }}"></script>
     <script type="text/javascript" src="{{ asset('assets/js/all_plugins.js') }}"></script>


     <script>
         // Initialize Rich Text Editor
         const rte = new RichTextEditor("#div_editor1");
     </script>
 @endpush
