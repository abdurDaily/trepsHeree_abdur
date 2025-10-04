<?php

namespace App\Http\Controllers\Backend\TourImages;

use App\Http\Controllers\Controller;
use App\Models\TourPackage\TourPackage;
use App\Models\TourImages\TourImage;
use Illuminate\Http\Request;

class TourImagesController extends Controller
{
    //* Show the form to upload additional images
    public function index()
    {
        $tourpackages = TourPackage::all();
        return view('backend.tourImages.store', compact('tourpackages'));
    }

    //* List all additional images
    public function show()
    {
        $packages = TourPackage::with('images')->latest()->paginate(5);
        return view('backend.tourImages.show', compact('packages'));
    }

    //* Store additional images
    public function store(Request $request)
    {
        $request->validate([
            'tourpackage_id' => 'required|exists:tour_packages,id',
            'additional_images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $additionalImagePaths = [];

        if ($request->hasFile('additional_images')) {
            foreach ($request->file('additional_images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/tour_packages'), $filename);
                $additionalImagePaths[] = 'uploads/tour_packages/' . $filename;
            }
        }

        if (!empty($additionalImagePaths)) {
            // Save or merge with existing images for the tour package
            $tourImage = TourImage::firstOrNew(['tourpackage_id' => $request->tourpackage_id]);
            $existing = $tourImage->additional_images ?? [];
            $tourImage->additional_images = array_merge($existing, $additionalImagePaths);
            $tourImage->save();
        }

        return redirect()->back()->with([
            'message' => 'Additional images uploaded successfully!',
            'alert-type' => 'success',
        ]);
    }

    //* Show form to edit additional images
    public function edit($id)
    {
        $image = TourImage::findOrFail($id);
        $tourpackages = TourPackage::all();
        $allImages = $image->additional_images ?? [];

        return view('backend.tourImages.edit', compact('image', 'tourpackages', 'allImages'));
    }

    //* Update additional images
    public function update(Request $request, $id)
    {
        $tourImage = TourImage::findOrFail($id);

        if ($request->hasFile('additional_images')) {
            $additionalImages = $tourImage->additional_images ?? [];
            foreach ($request->file('additional_images') as $file) {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/tour_packages'), $filename);
                $additionalImages[] = 'uploads/tour_packages/' . $filename;
            }
            $tourImage->additional_images = $additionalImages;
        }

        $tourImage->tourpackage_id = $request->tourpackage_id;
        $tourImage->save();

        return redirect()->route('dashboard.tourimage.show')->with([
            'message' => 'Additional images updated successfully!',
            'alert-type' => 'success',
        ]);
    }

    //* Delete all additional images for a record
    public function destroy($id)
    {
        $tourImage = TourImage::findOrFail($id);

        if ($tourImage->additional_images) {
            foreach ($tourImage->additional_images as $img) {
                if (file_exists(public_path($img))) {
                    unlink(public_path($img));
                }
            }
        }

        $tourImage->delete();

        return response()->json(['success' => true, 'message' => 'Images deleted successfully!']);
    }

    //* Delete a single additional image file
    public function delete(Request $request)
    {
        $path = $request->path;

        $image = TourImage::whereJsonContains('additional_images', $path)->first();
        if (!$image) return response()->json(['success' => false, 'message' => 'Image not found']);

        $additional = array_filter($image->additional_images, fn($img) => $img !== $path);
        $image->additional_images = count($additional) ? $additional : null;
        $image->save();

        if (file_exists(public_path($path))) unlink(public_path($path));

        return response()->json([
            'success' => true,
            'message' => 'Image deleted successfully!'
        ]);
    }
}
