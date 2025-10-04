<?php

namespace App\Http\Controllers\Backend\VisaProcessing;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\ApplicantDocuments\ApplicantDocument;
use App\Models\User; // Replace with VisaApplicant model if needed

class VisaProcessingController extends Controller
{
    /**
     * Show all visa applicants.
     */
    public function show(Request $request)
    {
        $query = User::query(); // Or VisaApplicant model

        // Search filter
        if ($request->filled('search')) {
            $terms = explode(' ', $request->search); // Support multi-word search
            $query->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $q->where(function ($subQ) use ($term) {
                        $subQ->where('name', 'like', "%{$term}%")
                            ->orWhere('applicant_surname', 'like', "%{$term}%")
                            ->orWhere('email', 'like', "%{$term}%")
                            ->orWhere('applicant_phone', 'like', "%{$term}%")
                            ->orWhere('applicant_phone_alter', 'like', "%{$term}%");
                    });
                }
            });
        }

        // Filter applicants based on remark
        switch ($request->filter) {
            case 'read':
                $query->whereNotNull('remark');
                break;
            case 'unread':
                $query->whereNull('remark');
                break;
            case 'all':
            default:
                break;
        }

        $applicants = $query->where('status', 0)->latest()->paginate(10);

        // AJAX request
        if ($request->ajax()) {
            return view('backend.applicant.partials.applicant-list', compact('applicants'))->render();
        }

        return view('backend.applicant.show', compact('applicants'));
    }





    /**
     * Save remark for an applicant.
     */
    public function saveRemark(Request $request, $id)
    {
        $request->validate([
            'remark' => 'nullable|string|max:500'
        ]);

        $applicant = User::findOrFail($id); // Replace with VisaApplicant
        $applicant->remark = $request->remark;
        $applicant->save();

        return redirect()->back()->with('success', 'Remark saved successfully.');
    }

    /**
     * Delete an applicant.
     */
    public function destroy($id)
    {
        $applicant = User::findOrFail($id); // Replace with VisaApplicant
        $applicant->delete();

        return redirect()->back()->with('success', 'Applicant deleted successfully.');
    }

    /**
     * Show the visa document upload form.
     */
    public function storeApplicantForm()
    {
        return view('backend.applicant.store');
    }

    /**
     * Store visa documents submitted from the form.
     */
    public function submitApplicantForm(Request $request)
    {
        $request->validate([
            'documents.*.passport_scanned_copy' => 'required|file|mimes:jpeg,png,webp',
            'documents.*.bank_statement' => 'required|file|mimes:pdf',
            'documents.*.bank_solvency_certificate' => 'required|file|mimes:pdf',
            'documents.*.hotel_booking_copy' => 'nullable|file|mimes:jpeg,png,webp,pdf',
            'documents.*.air_ticket_booking_copy' => 'nullable|file|mimes:jpeg,png,webp,pdf',
            'documents.*.previous_visa_copy' => 'nullable|file|mimes:jpeg,png,webp,pdf',
            'documents.*.marriage_certificate' => 'nullable|file|mimes:jpeg,png,webp,pdf',
        ]);

        // Loop through uploaded files directly
        foreach ($request->file('documents', []) as $index => $files) {
            $applicantDocument = new ApplicantDocument();
            $applicantDocument->user_id = Auth::id();

            $applicantDocument->passport_scanned_copy = $files['passport_scanned_copy']->store('visa_docs', 'public');
            $applicantDocument->bank_statement = $files['bank_statement']->store('visa_docs', 'public');
            $applicantDocument->bank_solvency_certificate = $files['bank_solvency_certificate']->store('visa_docs', 'public');

            $applicantDocument->hotel_booking_copy = isset($files['hotel_booking_copy'])
                ? $files['hotel_booking_copy']->store('visa_docs', 'public')
                : null;

            $applicantDocument->air_ticket_booking_copy = isset($files['air_ticket_booking_copy'])
                ? $files['air_ticket_booking_copy']->store('visa_docs', 'public')
                : null;

            $applicantDocument->previous_visa_copy = isset($files['previous_visa_copy'])
                ? $files['previous_visa_copy']->store('visa_docs', 'public')
                : null;

            $applicantDocument->marriage_certificate = isset($files['marriage_certificate'])
                ? $files['marriage_certificate']->store('visa_docs', 'public')
                : null;

            $applicantDocument->save();
        }

        return redirect()->back()->with('success', 'Documents uploaded successfully!');
    }


    //*     EDIT 
    public function editApplicantForm($id)
    {
        $applicantDocuments = ApplicantDocument::where('user_id', $id)->get();

        return view('backend.applicant.edit', compact('applicantDocuments', 'id'));
    }

    //* UPDATE 
    public function updateApplicantForm(Request $request, $id)
    {
        $request->validate([
            'documents.*.passport_scanned_copy' => 'nullable|file|mimes:jpeg,png,webp',
            'documents.*.bank_statement' => 'nullable|file|mimes:pdf',
            'documents.*.bank_solvency_certificate' => 'nullable|file|mimes:pdf',
            'documents.*.hotel_booking_copy' => 'nullable|file|mimes:jpeg,png,webp,pdf',
            'documents.*.air_ticket_booking_copy' => 'nullable|file|mimes:jpeg,png,webp,pdf',
            'documents.*.previous_visa_copy' => 'nullable|file|mimes:jpeg,png,webp,pdf',
            'documents.*.marriage_certificate' => 'nullable|file|mimes:jpeg,png,webp,pdf',
        ]);

        foreach ($request->file('documents', []) as $index => $files) {
            // Fetch existing or create new
            $applicantDocument = ApplicantDocument::find($request->documents[$index]['id'] ?? 0) ?? new ApplicantDocument();
            $applicantDocument->user_id = $id;

            // Only replace if new file uploaded
            if (isset($files['passport_scanned_copy'])) {
                $applicantDocument->passport_scanned_copy = $files['passport_scanned_copy']->store('visa_docs', 'public');
            }
            if (isset($files['bank_statement'])) {
                $applicantDocument->bank_statement = $files['bank_statement']->store('visa_docs', 'public');
            }
            if (isset($files['bank_solvency_certificate'])) {
                $applicantDocument->bank_solvency_certificate = $files['bank_solvency_certificate']->store('visa_docs', 'public');
            }
            if (isset($files['hotel_booking_copy'])) {
                $applicantDocument->hotel_booking_copy = $files['hotel_booking_copy']->store('visa_docs', 'public');
            }
            if (isset($files['air_ticket_booking_copy'])) {
                $applicantDocument->air_ticket_booking_copy = $files['air_ticket_booking_copy']->store('visa_docs', 'public');
            }
            if (isset($files['previous_visa_copy'])) {
                $applicantDocument->previous_visa_copy = $files['previous_visa_copy']->store('visa_docs', 'public');
            }
            if (isset($files['marriage_certificate'])) {
                $applicantDocument->marriage_certificate = $files['marriage_certificate']->store('visa_docs', 'public');
            }

            $applicantDocument->save();
        }

        return redirect()->route('visa.form.edit', $id)->with('success', 'Documents updated successfully!');
    }
}
