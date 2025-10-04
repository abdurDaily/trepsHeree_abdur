<?php

namespace App\Http\Controllers\Frontend;

use App\Models\User;
use App\Models\Blog\Blog;
use App\Models\TourPackage\TourPackage;
use Illuminate\Http\Request;
use App\Models\Category\Category;
use App\Http\Controllers\Controller;
use App\Models\About\About;
use App\Models\Banner\Banner;
use App\Models\FooterInfo;
use App\Models\TermsCondition\TermsCondition;
use App\Models\Visa\VisaProcessing;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class HomeController extends Controller
{
    //* ABOUT 
    public function about()
    {
        $about = About::select(
            'id',
            'title',
            'colortitle',
            'summary',
            'mission',
            'vision',
            'values',
            'thumbnail_alt_text',
            'thumbnail',
        )
            ->first();
        return view('frontend.about', compact('about'));
    }



    //* FRONTEND INDEX 
    public function frontendIndex()
    {
        $banner = Banner::select(
            'id',
            'title',
            'colortitle',
            'summary',
            'thumbnail_alt_text',
            'thumbnail',
        )
            ->first();

        // Fetch only active visas, eager load country to avoid N+1 queries, order by latest
        $visas = VisaProcessing::with('country')
            ->where('status', 1)
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get(); // 12 per page for frontend

        // Fetch blogs from featured categories
        $featuredBlogs = Blog::where('status', 1)
            ->whereHas('category', function ($q) {
                $q->where('status', 1)
                    ->where('is_featured', 1); // featured category
            })
            ->with('category')
            ->latest()
            ->take(6)
            ->get();

        // Fetch only featured tour packages
        $tourPackages = TourPackage::with('duration')
            ->where('status', 1)
            ->where('is_featured', 1) // only featured
            ->latest()
            ->take(6)
            ->get();

        // Decode JSON fields to arrays
        $tourPackages->transform(function ($package) {
            $package->inclusions = is_string($package->inclusions) ? json_decode($package->inclusions, true) ?? [] : $package->inclusions ?? [];
            $package->exclusions = is_string($package->exclusions) ? json_decode($package->exclusions, true) ?? [] : $package->exclusions ?? [];
            $package->daily_schedule = is_string($package->daily_schedule) ? json_decode($package->daily_schedule, true) ?? [] : $package->daily_schedule ?? [];
            $package->additional_images = is_string($package->additional_images) ? json_decode($package->additional_images, true) ?? [] : $package->additional_images ?? [];
            return $package;
        });
        //Contact
        $contact = FooterInfo::select(
            'emails',
            'contact_numbers',
            'location',
        )
            ->first();
        return view('index', compact('tourPackages', 'featuredBlogs', 'banner', 'visas', 'contact'));
    }


    //* VISA - Frontend Listing
    public function visaIndex()
    {
        // Fetch only active visas, eager load country to avoid N+1 queries, order by latest
        $visas = VisaProcessing::with('country')
            ->where('status', 1)
            ->orderBy('created_at', 'desc')
            ->get(); // 12 per page for frontend

        // dd($visas);
        // Return view with paginated visas
        return view('frontend.all_visa', compact('visas'));
    }

    //* VISA DETAILS
    public function visaDetails($slug)
    {
        $visa = VisaProcessing::with('country')
            ->where('slug', $slug)
            ->firstOrFail();

        return view('frontend.visa_details', compact('visa'));
    }


    //* VISA APPLICANT STORE
    public function visaApplicantDataStore(Request $request)
    {
        // Validate form data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'applicant_surname' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'applicant_phone' => 'required|string|max:20',
            'applicant_phone_alter' => 'nullable|string|max:20',
            'password' => 'required|string|min:6', // ensure password_confirmation input
            'applicant_address' => 'required|string|max:500',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Store user data
        $applicantInfo = new User();
        $applicantInfo->name = $request->name;
        $applicantInfo->applicant_surname = $request->applicant_surname;
        $applicantInfo->email = $request->email;
        $applicantInfo->applicant_phone = $request->applicant_phone;
        $applicantInfo->applicant_phone_alter = $request->applicant_phone_alter;
        $applicantInfo->password = $request->password;
        $applicantInfo->applicant_address = $request->applicant_address;
        $applicantInfo->save();

        return redirect()->route('dashboard.home');
    }

    //* VISA FORM
    public function visaFormIndex()
    {
        return view('frontend.visa_form');
    }

    //* ALL PACKAGES 
    public function packageIndex()
    {
        $tourPackages = TourPackage::with(['duration', 'images'])->latest()->get();
        // dd($tourPackages);
        return view('frontend.view_all_packages', compact('tourPackages'));
    }

    //* PACKAGE DETAILS 
    public function packageDetailsIndex($id)
    {
        $tourPackage = TourPackage::findOrFail($id);

        // Decode JSON fields safely
        $tourPackage->inclusions = json_decode($tourPackage->inclusions, true) ?? [];
        $tourPackage->exclusions = json_decode($tourPackage->exclusions, true) ?? [];
        $tourPackage->daily_schedule = json_decode($tourPackage->daily_schedule, true) ?? [];
        $tourPackage->additional_images = json_decode($tourPackage->additional_images, true) ?? [];

        $tourImages = collect([]);

        // Add featured image first
        if (!empty($tourPackage->featured_img_path)) {
            $tourImages->push((object)[
                'image' => $tourPackage->featured_img_path,
                'alt' => $tourPackage->featured_img_alt ?? $tourPackage->title
            ]);
        }

        // Add additional images
        foreach ($tourPackage->additional_images as $img) {
            $tourImages->push((object)[
                'image' => $img,
                'alt' => $tourPackage->title
            ]);
        }

        return view('frontend.packageDetails', compact('tourPackage', 'tourImages'));
    }



    //* CHECKOUT  
    public function chceckoutIndex()
    {
        return view('frontend.checkout');
    }

    //* BLOGS 
    public function blogIndex()
    {
        // Only fetch blogs where both blog and category are active
        $blogs = Blog::where('status', 1)
            ->whereHas('category', function ($query) {
                $query->where('status', 1);
            })
            ->with('category') // eager load category
            ->latest()
            ->paginate(9);

        return view('frontend.blog_all', compact('blogs'));
    }



    //* BLOG DETAILS 
    public function blogDetails($slug)
    {
        $blog = Blog::with('category')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        // Session key for viewed blogs
        $viewedBlogs = session()->get('viewed_blogs', []);

        if (!in_array($blog->id, $viewedBlogs)) {
            $blog->increment('views'); // increment only once per session
            $viewedBlogs[] = $blog->id;
            session(['viewed_blogs' => $viewedBlogs]);
        }

        $relatedBlogs = Blog::where('status', 1)
            ->where('category_id', $blog->category_id)
            ->where('id', '!=', $blog->id)
            ->latest()
            ->take(3)
            ->get();

        $categories = Category::where('status', 1)->get();

        return view('frontend.blog_details', compact('blog', 'relatedBlogs', 'categories'));
    }


    public function blogsByCategory($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $blogs = Blog::where('category_id', $category->id)
            ->where('status', 1)
            ->latest()
            ->paginate(9); // paginate instead of get()

        return view('frontend.blog_all', compact('blogs', 'category'));
    }



    //* CONTACT 
    public function contactIndex()
    {
        $contact = FooterInfo::select(
            'emails',
            'contact_numbers',
            'location',
        )
            ->first();
        return view('frontend.contact', compact('contact'));
    }

    //* LOGIN 
    public function loginIndex()
    {
        return view('frontend.login');
    }

    //* TERMS 
    public function termsIndex()
    {
        $termsCondition = TermsCondition::select(
            'description',
        )
            ->first();
        return view('frontend.terms', compact('termsCondition'));
    }
}
