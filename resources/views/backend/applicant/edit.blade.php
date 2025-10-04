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
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
  }

  .remove-btn {
    font-size: 1.5rem;
    font-weight: bold;
    cursor: pointer;
    transition: color 0.2s ease;
  }
  .remove-btn:hover { color: #dc2626; }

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

  .btn-outline-yellow {
    border: 2px solid #fbbf24;
    color: #92400e;
    font-weight: 600;
    padding: 0.75rem 2rem;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
    margin-top: 0.5rem;
  }
  .btn-outline-yellow:hover { background: #fbbf24; color: #1f2937; }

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
    .btn-outline-yellow, .btn-yellow { width: 100%; }
  }

  .existing-file-link {
    display: block;
    margin-bottom: 0.5rem;
    font-size: 0.875rem;
    color: #1d4ed8;
    text-decoration: underline;
  }
</style>
@endpush

<div class="max-w-6xl mx-auto my-8 px-4">
  <h1 class="text-3xl font-bold text-center text-[#1a6d91] mb-10 tracking-wide">Edit Documents</h1>

  <form action="{{ route('dashboard.visa.form.update', $id) }}" method="POST" enctype="multipart/form-data" id="document-form">
    @csrf
    <div id="documents-container">
      @foreach($applicantDocuments as $index => $doc)
      <section class="document-section">
        <h2>
          Document Set
          <button type="button" class="remove-btn">&times;</button>
        </h2>
        <div class="columns">
          <div class="column">
            <label>1. Passport Scanned Copy (JPG)</label>
            <input type="file" name="documents[{{ $index }}][passport_scanned_copy]" class="filepond" />
            @if($doc->passport_scanned_copy)
              <a href="{{ asset('storage/'.$doc->passport_scanned_copy) }}" target="_blank" class="existing-file-link">View Existing</a>
            @endif

            <label>2. Bank Statement of the last 06 months (PDF)</label>
            <input type="file" name="documents[{{ $index }}][bank_statement]" class="filepond" />
            @if($doc->bank_statement)
              <a href="{{ asset('storage/'.$doc->bank_statement) }}" target="_blank" class="existing-file-link">View Existing</a>
            @endif

            <label>3. Bank Solvency Certificate (PDF)</label>
            <input type="file" name="documents[{{ $index }}][bank_solvency_certificate]" class="filepond" />
            @if($doc->bank_solvency_certificate)
              <a href="{{ asset('storage/'.$doc->bank_solvency_certificate) }}" target="_blank" class="existing-file-link">View Existing</a>
            @endif

            <label>4. Hotel Booking Copy</label>
            <input type="file" name="documents[{{ $index }}][hotel_booking_copy]" class="filepond" />
            @if($doc->hotel_booking_copy)
              <a href="{{ asset('storage/'.$doc->hotel_booking_copy) }}" target="_blank" class="existing-file-link">View Existing</a>
            @endif
          </div>

          <div class="column">
            <label>5. Air Ticket Booking Copy</label>
            <input type="file" name="documents[{{ $index }}][air_ticket_booking_copy]" class="filepond" />
            @if($doc->air_ticket_booking_copy)
              <a href="{{ asset('storage/'.$doc->air_ticket_booking_copy) }}" target="_blank" class="existing-file-link">View Existing</a>
            @endif

            <label>6. Previous Visa Copy</label>
            <input type="file" name="documents[{{ $index }}][previous_visa_copy]" class="filepond" />
            @if($doc->previous_visa_copy)
              <a href="{{ asset('storage/'.$doc->previous_visa_copy) }}" target="_blank" class="existing-file-link">View Existing</a>
            @endif

            <label>7. Marriage Certificate or Nikahnama</label>
            <input type="file" name="documents[{{ $index }}][marriage_certificate]" class="filepond" />
            @if($doc->marriage_certificate)
              <a href="{{ asset('storage/'.$doc->marriage_certificate) }}" target="_blank" class="existing-file-link">View Existing</a>
            @endif
          </div>
        </div>

        <input type="hidden" name="documents[{{ $index }}][id]" value="{{ $doc->id }}">
      </section>
      @endforeach
    </div>

    <div class="flex flex-wrap justify-center gap-4">
      <button type="button" id="add-document-btn" class="btn-outline-yellow">+ Add More Persons</button>
      <button type="submit" class="btn-yellow">Update Documents</button>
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

const documentsContainer = document.getElementById('documents-container');
const addBtn = document.getElementById('add-document-btn');
let formIndex = {{ count($applicantDocuments) }};

// FilePond initialization
function initFilePond(container){
  container.querySelectorAll('input.filepond').forEach(input => {
    FilePond.create(input, {
      allowMultiple: false,
      storeAsFile: true,
      labelIdle: 'Drag & Drop or <span class="filepond--label-action">Browse</span>',
      server: null
    });
  });
}

// Add new empty document section
function documentTemplate(index){
  return `
  <section class="document-section">
    <h2>
      Document Set
      <button type="button" class="remove-btn">&times;</button>
    </h2>
    <div class="columns">
      <div class="column">
        <label>1. Passport Scanned Copy (JPG)</label>
        <input type="file" name="documents[${index}][passport_scanned_copy]" class="filepond" />

        <label>2. Bank Statement of the last 06 months (PDF)</label>
        <input type="file" name="documents[${index}][bank_statement]" class="filepond" />

        <label>3. Bank Solvency Certificate (PDF)</label>
        <input type="file" name="documents[${index}][bank_solvency_certificate]" class="filepond" />

        <label>4. Hotel Booking Copy</label>
        <input type="file" name="documents[${index}][hotel_booking_copy]" class="filepond" />
      </div>
      <div class="column">
        <label>5. Air Ticket Booking Copy</label>
        <input type="file" name="documents[${index}][air_ticket_booking_copy]" class="filepond" />

        <label>6. Previous Visa Copy</label>
        <input type="file" name="documents[${index}][previous_visa_copy]" class="filepond" />

        <label>7. Marriage Certificate or Nikahnama</label>
        <input type="file" name="documents[${index}][marriage_certificate]" class="filepond" />
      </div>
    </div>
  </section>
  `;
}

// Add new document section
function addDocumentForm(){
  const wrapper = document.createElement('div');
  wrapper.innerHTML = documentTemplate(formIndex);
  const section = wrapper.firstElementChild;

  section.querySelector('.remove-btn').addEventListener('click', () => section.remove());
  documentsContainer.appendChild(section);
  initFilePond(section);

  formIndex++;
}

// Initialize existing FilePond inputs
initFilePond(documentsContainer);

// Add first empty form if needed
addBtn.addEventListener('click', addDocumentForm);

// Toastr notifications
@if(session('success'))
  toastr.success("{{ session('success') }}");
@endif
@if(session('error'))
  toastr.error("{{ session('error') }}");
@endif
</script>
@endpush
