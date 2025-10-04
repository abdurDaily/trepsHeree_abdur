@extends('backend.layouts')

@section('backend_contains')

@push('backend_css')
<link href="https://unpkg.com/filepond/dist/filepond.min.css" rel="stylesheet" />
<link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css" rel="stylesheet" />
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">

<style>
  .filepond--credits { display: none !important; }
  .filepond--root { 
    border-radius: 0.75rem; 
    border: 2px dashed #d1d5db; 
    padding: 0.75rem; 
    background: transparent; 
  }
  .filepond--root:hover { border-color: #fbbf24; box-shadow: 0 4px 12px rgba(251,191,36,0.2); }

  .document-section {
    border: 1px solid #e5e7eb;
    border-radius: 0.75rem;
    padding: 1.5rem;
    background-color: #ffffff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.06);
    margin-bottom: 1.5rem;
    position: relative;
  }

  .document-section h2 {
    font-size: 1.125rem;
    font-weight: 600;
    color: #fbbf24;
    margin-bottom: 1.5rem;
  }

  input, select, textarea {
    width: 100%;
    border: 2px dashed #d1d5db;
    border-radius: 0.5rem;
    padding: 0.75rem 1rem;
    background: transparent;
    color: #374151;
    font-size: 0.95rem;
    margin-bottom: 0.75rem;
  }

  input:focus, textarea:focus, select:focus {
    outline: none;
    box-shadow: 0 0 0 3px rgba(251,191,36,0.25);
  }

  .btn-yellow {
    background: #fbbf24;
    color: #1f2937;
    font-weight: 600;
    padding: 0.75rem 2rem;
    border-radius: 0.5rem;
    box-shadow: 0 4px 12px rgba(251,191,36,0.4);
    transition: all 0.2s ease;
    margin-top: 1.5rem;
  }
  .btn-yellow:hover { background: #f59e0b; color: #fff; box-shadow: 0 6px 16px rgba(245,158,11,0.6); }

  /* 2 column layout for desktop, single column on mobile */
  .columns {
    display: flex;
    flex-wrap: wrap;
    gap: 1rem;
  }
  .column {
    flex: 1 1 calc(50% - 0.5rem);
    display: flex;
    flex-direction: column;
  }

  @media (max-width: 768px) {
    .column { flex: 1 1 100%; }
    .btn-yellow { width: 100%; }
  }
</style>
@endpush

<div class="max-w-6xl mx-auto my-8 px-4">
  <h1 class="text-3xl font-bold text-center text-[#1a6d91] mb-10 tracking-wide">Upload Documents</h1>

  <form action="{{ route('dashboard.visa.form.submit') }}" method="POST" enctype="multipart/form-data" id="document-form">
    @csrf

    <section class="document-section">
      <h2>Document Details</h2>
      <div class="columns">
        <div class="column">
          <label>1. Passport Scanned Copy (JPG)*</label>
          <input type="file" name="documents[0][passport_scanned_copy]" class="filepond" accept="image/jpeg,image/png,webp" required />

          <label>2. Bank Statement of the last 06 months (PDF)*</label>
          <input type="file" name="documents[0][bank_statement]" class="filepond" accept="application/pdf" required />

          <label>3. Bank Solvency Certificate (PDF)*</label>
          <input type="file" name="documents[0][bank_solvency_certificate]" class="filepond" accept="application/pdf" required />

          <label>4. Hotel Booking Copy</label>
          <input type="file" name="documents[0][hotel_booking_copy]" class="filepond" accept="image/jpeg,image/png,webp,pdf" />
        </div>

        <div class="column">
          <label>5. Air Ticket Booking Copy</label>
          <input type="file" name="documents[0][air_ticket_booking_copy]" class="filepond" accept="image/jpeg,image/png,webp,pdf" />

          <label>6. Previous Visa Copy</label>
          <input type="file" name="documents[0][previous_visa_copy]" class="filepond" accept="image/jpeg,image/png,webp,pdf" />

          <label>7. Marriage Certificate or Nikahnama</label>
          <input type="file" name="documents[0][marriage_certificate]" class="filepond" accept="image/jpeg,image/png,webp,pdf" />
        </div>
      </div>
    </section>

    <div class="flex justify-center">
      <button type="submit" class="btn-yellow">Submit Documents</button>
    </div>
  </form>
</div>

@endsection

@push('backend_js')
<script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.js"></script>
<script src="https://unpkg.com/filepond/dist/filepond.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
FilePond.registerPlugin(FilePondPluginImagePreview);

// Initialize FilePond on all inputs
document.querySelectorAll('input.filepond').forEach(input => {
  FilePond.create(input, {
    allowMultiple: false,
    storeAsFile: true,
    labelIdle: 'Drag & Drop or <span class="filepond--label-action">Browse</span>',
    server: null
  });
});

// Toastr notifications
@if(session('success'))
  toastr.success("{{ session('success') }}");
@endif

@if(session('error'))
  toastr.error("{{ session('error') }}");
@endif
</script>
@endpush
