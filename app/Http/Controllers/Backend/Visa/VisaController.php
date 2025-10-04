<?php

namespace App\Http\Controllers\Backend\Visa;

use Illuminate\Database\QueryException;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Country\Country;
use App\Models\Visa\VisaProcessing;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class VisaController extends Controller
{
    // Show create form
    public function index()
    {
        $countries = Country::where('status', 1)->get();
        return view('backend.visa.index', compact('countries'));
    }

    // Store visa
    public function store(Request $request)
    {
        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'title' => 'required|string|max:255',
        ]);

        try {
            $visa = new VisaProcessing();

            $visa->country_id = $request->country_id;
            $visa->title = $request->title;
            $visa->slug = $request->slug ?: Str::slug($request->title) . '-' . time();

            // Dynamic fields as array
            $visa->visa_type = $request->visa_type ?? [];
            $visa->procedure = $request->procedure ?? [];
            $visa->eligibility = $request->eligibility ?? [];
            $visa->document_checklist = $request->document_checklist ?? [];
            $visa->processing_steps = $request->processing_steps ?? [];

            // Rich text fields
            $visa->requirements = $request->requirements ?? '';
            $visa->overview = $request->overview ?? '';
            $visa->benefits = $request->benefits ?? '';
            $visa->notes = $request->notes ?? '';

            // FAQs
            $faqs = [];
            if ($request->faq_question) {
                foreach ($request->faq_question as $i => $question) {
                    if (!empty($question)) {
                        $faqs[] = [
                            'question' => $question,
                            'answer' => $request->faq_answer[$i] ?? ''
                        ];
                    }
                }
            }
            $visa->faqs = $faqs;

            // Extra fields
            $visa->validity = $request->validity;
            $visa->stay_duration = $request->stay_duration;
            $visa->processing_time = $request->processing_time;
            $visa->fee = $request->fee;
            $visa->service_charge = $request->service_charge;
            $visa->total_cost = $request->total_cost;

            $visa->embassy_fee_included = $request->embassy_fee_included ?? null;
            $visa->extension_available = $request->extension_available ?? null;
            $visa->support_contact = $request->support_contact ?? null;
            $visa->apply_link = $request->apply_link ?? null;
            $visa->status = $request->boolean('status', true);
            $visa->featured = $request->boolean('featured', false);

            // SEO
            $visa->meta_title = $request->meta_title ?? '';
            $visa->meta_keywords = $request->meta_keywords ?? '';
            $visa->meta_description = $request->meta_description ?? '';

            // Image fields
            $visa->featured_img = $request->featured_img ?? null;
            $visa->additional_img = $request->additional_img ?? [];

            $visa->save();

            return redirect()->route('dashboard.visa.list')->with('success', 'Visa created successfully!');
        } catch (QueryException $e) {
            Log::error('Visa creation failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to create visa. Please check the data and try again.');
        } catch (\Exception $e) {
            Log::error('Visa creation error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'An unexpected error occurred. Please try again.');
        }
    }

    // List all visas
    public function list()
    {
        $visas = VisaProcessing::with('country')->latest()->get();
        return view('backend.visa.list', compact('visas'));
    }

    // Edit form
    public function edit($id)
    {
        $visa = VisaProcessing::findOrFail($id);
        $countries = Country::where('status', 1)->get();
        return view('backend.visa.edit', compact('visa', 'countries'));
    }

    // Update visa
    public function update(Request $request, $id)
    {
        $visa = VisaProcessing::findOrFail($id);

        $request->validate([
            'country_id' => 'required|exists:countries,id',
            'title' => 'required|string|max:255',
        ]);

        try {
            $visa->country_id = $request->country_id;
            $visa->title = $request->title;
            $visa->slug = $request->slug ?: Str::slug($request->title) . '-' . time();

            $visa->visa_type = $request->visa_type ?? [];
            $visa->procedure = $request->procedure ?? [];
            $visa->eligibility = $request->eligibility ?? [];
            $visa->document_checklist = $request->document_checklist ?? [];
            $visa->processing_steps = $request->processing_steps ?? [];

            $visa->requirements = $request->requirements ?? '';
            $visa->overview = $request->overview ?? '';
            $visa->benefits = $request->benefits ?? '';
            $visa->notes = $request->notes ?? '';

            $faqs = [];
            if ($request->faq_question) {
                foreach ($request->faq_question as $i => $question) {
                    if (!empty($question)) {
                        $faqs[] = [
                            'question' => $question,
                            'answer' => $request->faq_answer[$i] ?? ''
                        ];
                    }
                }
            }
            $visa->faqs = $faqs;

            $visa->validity = $request->validity;
            $visa->stay_duration = $request->stay_duration;
            $visa->processing_time = $request->processing_time;
            $visa->fee = $request->fee;
            $visa->service_charge = $request->service_charge;
            $visa->total_cost = $request->total_cost;

            $visa->embassy_fee_included = $request->embassy_fee_included ?? null;
            $visa->extension_available = $request->extension_available ?? null;
            $visa->support_contact = $request->support_contact ?? null;
            $visa->apply_link = $request->apply_link ?? null;
            $visa->status = $request->boolean('status', $visa->status);
            $visa->featured = $request->boolean('featured', $visa->featured);

            $visa->meta_title = $request->meta_title ?? '';
            $visa->meta_keywords = $request->meta_keywords ?? '';
            $visa->meta_description = $request->meta_description ?? '';

            // Image fields
            if ($request->has('featured_img')) {
                $visa->featured_img = $request->featured_img;
            }
            if ($request->has('additional_img')) {
                $visa->additional_img = $request->additional_img ?? [];
            }

            $visa->save();

            return redirect()->route('dashboard.visa.list')->with('success', 'Visa updated successfully!');
        } catch (QueryException $e) {
            Log::error('Visa update failed: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update visa. Please check the data and try again.');
        } catch (\Exception $e) {
            Log::error('Visa update error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'An unexpected error occurred. Please try again.');
        }
    }

    // Delete visa
    public function destroy($id)
    {
        try {
            $visa = VisaProcessing::findOrFail($id);
            $visa->delete();
            return redirect()->route('dashboard.visa.list')->with('success', 'Visa deleted successfully!');
        } catch (QueryException $e) {
            Log::error('Visa deletion failed: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to delete visa. Please try again.');
        } catch (\Exception $e) {
            Log::error('Visa deletion error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'An unexpected error occurred. Please try again.');
        }
    }

    //**APPLICANT DATA STORE */
    public function applicantDataStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'applicant_phone' => 'required|string',
            'applicant_phone_alter' => 'nullable|string',
            'applicant_address' => 'required|string',
            'profile_image' => 'nullable|image|max:2048',
        ]);

        try {
            $data = $request->only([
                'name',
                'email',
                'password',
                'applicant_phone',
                'applicant_phone_alter',
                'applicant_address'
            ]);

            // Hash password
            $data['password'] = Hash::make($data['password']);

            // Upload profile image
            if ($request->hasFile('profile_image')) {
                $data['profile_image'] = $request->file('profile_image')
                    ->store('profiles', 'public');
            }
            $user = User::create($data);
            // dd($user);

            return response()->json([
                'success' => true,
                'message' => 'Application submitted successfully!',
                'redirect' => route('dashboard.home')
            ]);
        } catch (QueryException $e) {
            if ($e->getCode() == 23000) {
                return response()->json([
                    'success' => false,
                    'errors' => [
                        'email' => 'This email is already registered!'
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong!'
            ]);
        }
    }
}
