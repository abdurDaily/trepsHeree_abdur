<?php

namespace App\Http\Controllers\Backend\TourPackage;
use Illuminate\Support\Facades\File;

use App\Http\Controllers\Controller;
use App\Models\Duration\Duration;
use App\Models\TourPackage\TourPackage;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class TourPackageController extends Controller
{
    //* INDEX
    public function index()
    {
        $durations = Duration::where('status', 1)->get();
        $packages = TourPackage::with('duration')->latest()->get();
        return view('backend.tour_package.index', compact('packages', 'durations'));
    }

    //* CREATE TOUR PACKAGE
    public function store(Request $request)
    {
        $request->validate([
            'duration_id' => 'required|exists:durations,id',
            'title' => 'required|string|max:255',
            'regular_price' => 'required|numeric',
            'featured_img_path' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'additional_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $package = new TourPackage();
        $package->duration_id = $request->duration_id;
        $package->title = $request->title;
        $package->regular_price = $request->regular_price;
        $package->sale_price = $request->sale_price;
        $package->package_overview = $request->package_overview;
        $package->package_description = $request->package_description ??$request->package_description;
        $package->featured_img_alt = $request->featured_img_alt;
        $package->location = $request->location;
        $package->status = 1;
        $package->is_featured = $request->boolean('is_featured', 0);

        $package->meta_title = $request->meta_title;
        $package->meta_keywords = $request->meta_keywords;
        $package->meta_description = $request->meta_description;

        // JSON encode arrays
        $package->inclusions = $request->inclusions ? json_encode(array_map('trim', $request->inclusions)) : null;
        $package->exclusions = $request->exclusions ? json_encode(array_map('trim', $request->exclusions)) : null;
        $package->daily_schedule = $request->daily_schedule ? json_encode(array_map('trim', $request->daily_schedule)) : null;

        // Featured Image
        if ($request->hasFile('featured_img_path')) {
            $file = $request->file('featured_img_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tour_packages'), $filename);
            $package->featured_img_path = 'uploads/tour_packages/' . $filename;
        }

        // Additional Images
        if ($request->hasFile('additional_images')) {
            $additionalImages = [];
            foreach ($request->file('additional_images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/tour_packages'), $filename);
                $additionalImages[] = 'uploads/tour_packages/' . $filename;
            }
            $package->additional_images = json_encode($additionalImages);
        }

        $package->save();

        return redirect()->route('dashboard.tour_package.list')
            ->with('success', 'Tour Package created successfully!');
    }

    //* LIST VIEW
    public function list()
    {
        $packages = TourPackage::with('duration')->latest()->get();
        return view('backend.tour_package.list', compact('packages'));
    }

    //* DATATABLE JSON
    public function listData()
    {
        try {
            $packages = TourPackage::with('duration')->select('tour_packages.*');

            return DataTables::of($packages)
                ->addIndexColumn()
                ->addColumn('duration', fn($row) => $row->duration?->name ?? '-')
                ->addColumn('featured_image', fn($row) =>
                $row->featured_img_path ? '<img src="' . asset($row->featured_img_path) . '" width="60">' : '-')
                ->addColumn('inclusions', fn($row) =>
                is_array($row->inclusions) ? implode(', ', $row->inclusions) : '-')
                ->addColumn('exclusions', fn($row) =>
                is_array($row->exclusions) ? implode(', ', $row->exclusions) : '-')
                ->addColumn('status', fn($row) => $row->status ? 'Active' : 'Inactive')
                ->addColumn('is_featured', fn($row) => $row->is_featured ? 'Yes' : 'No')
                ->rawColumns(['featured_image'])
                ->make(true);
        } catch (\Throwable $e) {
            return response()->json([
                'error' => true,
                'message' => $e->getMessage(),
            ], 500);
        }
    }

    //* EDIT TOUR PACKAGE
    public function edit($id)
    {
        $package = TourPackage::findOrFail($id);
        $durations = Duration::where('status', 1)->get();
        return view('backend.tour_package.edit', compact('package', 'durations'));
    }

    //* UPDATE TOUR PACKAGE
    public function update(Request $request, $id)
    {
        $package = TourPackage::findOrFail($id);

        $request->validate([
            'duration_id' => 'required|exists:durations,id',
            'title' => 'required|string|max:255',
            'regular_price' => 'required|numeric',
            'featured_img_path' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'additional_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $package->duration_id = $request->duration_id;
        $package->title = $request->title;
        $package->regular_price = $request->regular_price;
        $package->sale_price = $request->sale_price;
        $package->package_overview = $request->package_overview;
        $package->package_description = $request->package_description;
        $package->featured_img_alt = $request->featured_img_alt;
        $package->location = $request->location;
        $package->meta_title = $request->meta_title;
        $package->meta_keywords = $request->meta_keywords;
        $package->meta_description = $request->meta_description;
        $package->inclusions = $request->inclusions ? json_encode(array_map('trim', $request->inclusions)) : null;
        $package->exclusions = $request->exclusions ? json_encode(array_map('trim', $request->exclusions)) : null;
        $package->daily_schedule = $request->daily_schedule ? json_encode(array_map('trim', $request->daily_schedule)) : null;
        $package->is_featured = $request->boolean('is_featured', 0);
        $package->status = $request->boolean('status', $package->status);

        // Featured Image
        if ($request->hasFile('featured_img_path')) {
            if ($package->featured_img_path && file_exists(public_path($package->featured_img_path))) {
                @unlink(public_path($package->featured_img_path));
            }
            $file = $request->file('featured_img_path');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tour_packages'), $filename);
            $package->featured_img_path = 'uploads/tour_packages/' . $filename;
        }

        // Additional Images
        if ($request->hasFile('additional_images')) {
            $existingImages = $package->additional_images ? json_decode($package->additional_images, true) : [];
            foreach ($request->file('additional_images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/tour_packages'), $filename);
                $existingImages[] = 'uploads/tour_packages/' . $filename;
            }
            $package->additional_images = json_encode($existingImages);
        }

        $package->save();

        return redirect()->route('dashboard.tour_package.list')
            ->with('success', 'Tour Package updated successfully!');
    }

    //* DELETE TOUR PACKAGE
    public function destroy($id)
    {
        $package = TourPackage::findOrFail($id);

        // Delete featured image
        if ($package->featured_img_path && file_exists(public_path($package->featured_img_path))) {
            @unlink(public_path($package->featured_img_path));
        }

        // Delete additional images
        if ($package->additional_images) {
            foreach (json_decode($package->additional_images, true) as $img) {
                if (file_exists(public_path($img))) {
                    @unlink(public_path($img));
                }
            }
        }

        $package->delete();

        return redirect()->route('dashboard.tour_package.list')
            ->with('success', 'Tour Package deleted successfully!');
    }

    //* TOGGLE STATUS
    public function toggleStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:tour_packages,id',
            'status' => 'required|boolean'
        ]);

        $package = TourPackage::findOrFail($request->id);
        $package->status = $request->status;
        $package->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully!',
            'status' => $package->status
        ]);
    }


    public function deleteAdditionalImage(Request $request)
    {
        $request->validate([
            'package_id' => 'required|integer|exists:tour_packages,id',
            'path' => 'required|string',
        ]);

        $package = TourPackage::find($request->package_id);
        $additionalImages = $package->additional_images ? json_decode($package->additional_images, true) : [];

        if (!in_array($request->path, $additionalImages)) {
            return response()->json(['success' => false, 'message' => 'Image not found']);
        }

        // Delete file from server
        if (File::exists(public_path($request->path))) {
            File::delete(public_path($request->path));
        }

        // Remove image from array and update DB
        $additionalImages = array_values(array_filter($additionalImages, fn($img) => $img != $request->path));
        $package->additional_images = json_encode($additionalImages);
        $package->save();

        return response()->json(['success' => true, 'message' => 'Image deleted successfully']);
    }
}
