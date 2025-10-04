@extends('frontend.layout')

@section('frontend-layout')

@push('front_end_css')
<!-- FilePond styles -->
<link href="https://unpkg.com/filepond/dist/filepond.min.css" rel="stylesheet" />
<link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css" rel="stylesheet" />

<style>
  .filepond--credits { display: none !important; }
  .filepond--root {
    border-radius: 0.75rem;
    border: 2px dashed #d1d5db;
    padding: 1rem;
    transition: all 0.3s ease;
  }
  .filepond--root:hover {
    border-color: #fbbf24;
    box-shadow: 0 4px 12px rgba(251, 191, 36, 0.2);
  }
  .btn-yellow {
    background: #fbbf24;
    color: #1f2937;
    font-weight: 600;
    padding: 0.75rem 2rem;
    border-radius: 0.5rem;
    box-shadow: 0 4px 8px rgba(251, 191, 36, 0.4);
    transition: all 0.2s ease;
  }
  .btn-yellow:hover {
    background: #f59e0b;
    color: white;
    box-shadow: 0 6px 14px rgba(245, 158, 11, 0.7);
  }
  .btn-outline-yellow {
    border: 2px solid #fbbf24;
    color: #92400e;
    font-weight: 600;
    padding: 0.75rem 2rem;
    border-radius: 0.5rem;
    transition: all 0.2s ease;
  }
  .btn-outline-yellow:hover {
    background: #fbbf24;
    color: #1f2937;
  }
</style>
@endpush

<div class="max-w-5xl mx-auto my-8">
  <h1 class="text-2xl lg:text-3xl font-bold text-[#1a6d91] text-center mb-8">Upload General Documents</h1>

  <form action="" method="POST" enctype="multipart/form-data" id="document-form" class="space-y-10">
    @csrf

    <!-- Container where forms will be added -->
    <div id="documents-container"></div>

    <div class="flex flex-wrap gap-4 justify-center">
      <button type="button" id="add-document-btn" class="btn-outline-yellow">+ Add Document Set</button>
      <button type="submit" class="btn-yellow">Submit Documents</button>
    </div>
  </form>
</div>

@endsection

@push('front_end_js')
<!-- FilePond plugins -->
<script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.js"></script>
<script src="https://unpkg.com/filepond/dist/filepond.min.js"></script>

<script>
  FilePond.registerPlugin(FilePondPluginImagePreview);

  // Template for one document set
  const documentTemplate = (index) => `
    <section class="rounded-lg border border-gray-200 shadow-md p-6 space-y-6 relative">
      <h2 class="text-lg font-semibold text-yellow-600 flex justify-between">
        Document Set
        <button type="button" class="remove-btn text-red-600 hover:text-red-800 text-xl font-bold">&times;</button>
      </h2>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
          <label class="block font-semibold mb-2">1. Passport Scanned Copy (JPG)*</label>
          <input type="file" name="documents[${index}][passport_scanned_copy]" class="filepond" accept="image/jpeg,image/png" required />
        </div>

        <div>
          <label class="block font-semibold mb-2">2. Bank Statement of the last 06 months (PDF)*</label>
          <input type="file" name="documents[${index}][bank_statement]" class="filepond" accept="application/pdf" required />
        </div>

        <div>
          <label class="block font-semibold mb-2">3. Bank Solvency Certificate (PDF)*</label>
          <input type="file" name="documents[${index}][bank_solvency_certificate]" class="filepond" accept="application/pdf" required />
        </div>

        <div>
          <label class="block font-semibold mb-2">4. Hotel Booking Copy</label>
          <input type="file" name="documents[${index}][hotel_booking_copy]" class="filepond" accept="image/jpeg,image/png,application/pdf" />
        </div>

        <div>
          <label class="block font-semibold mb-2">5. Air Ticket Booking Copy</label>
          <input type="file" name="documents[${index}][Air_ticket_booking_copy]" class="filepond" accept="image/jpeg,image/png,application/pdf" />
        </div>

        <div>
          <label class="block font-semibold mb-2">6. Previous Visa Copy</label>
          <input type="file" name="documents[${index}][previous_visa_copy]" class="filepond" accept="image/jpeg,image/png,application/pdf" />
        </div>

        <div class="md:col-span-2">
          <label class="block font-semibold mb-2">7. Marriage Certificate or Nikahnama</label>
          <input type="file" name="documents[${index}][marriage_certificate]" class="filepond" accept="image/jpeg,image/png,application/pdf" />
        </div>
      </div>
    </section>
  `;

  const documentsContainer = document.getElementById('documents-container');
  const addBtn = document.getElementById('add-document-btn');

  let formIndex = 0;

  // Function to initialize FilePond in a given container
  function initFilePond(container) {
    container.querySelectorAll('input.filepond').forEach(input => {
      FilePond.create(input, {
        allowMultiple: false,
        labelIdle: 'Drag & Drop or <span class="filepond--label-action">Browse</span>',
      });
    });
  }

  function addDocumentForm() {
    const wrapper = document.createElement('div');
    wrapper.innerHTML = documentTemplate(formIndex);
    const section = wrapper.firstElementChild;

    // Attach remove handler
    section.querySelector('.remove-btn').addEventListener('click', () => section.remove());

    documentsContainer.appendChild(section);

    // Initialize FilePond inside this section
    initFilePond(section);

    formIndex++;
  }

  // Add first form on load
  addDocumentForm();

  // Add more on button click
  addBtn.addEventListener('click', addDocumentForm);
</script>
@endpush
