<?php

namespace App\Http\Controllers\Backend\About;

use Exception;
use App\Models\About\About;
use App\Helpers\HelperClass;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    public function edit()
    {
        $about = About::first(); // could be null
        return view('backend.about.about_create_edite', compact('about'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'colortitle' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:500',
            'mission' => 'nullable|string|max:500',
            'vision' => 'nullable|string|max:500',
            'values' => 'nullable|string|max:500',
            'thumbnail_alt_text' => 'nullable|string|max:250',
            'thumbnail' => 'nullable|mimes:png,jpg,jpeg,webp|max:1024',
            // SEO meta
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
        ]);

        try {
            $about = About::first() ?? new About(); // ✅ create if null

            $about->title = $request->title;
            $about->colortitle = $request->colortitle;
            $about->summary = $request->summary;
            $about->mission = $request->mission;
            $about->vision = $request->vision;
            $about->values = $request->values;

            $about->thumbnail_alt_text = $request->thumbnail_alt_text;
            $about->thumbnail = HelperClass::image_uploader($request, 'thumbnail', $about, 'about');

            // SEO Meta
            $about->meta_title = $request->meta_title ?? null;
            $about->meta_description = $request->meta_description ?? null;
            $about->meta_keywords = $request->meta_keywords ?? null;

            $about->save();

            return redirect()->route('dashboard.about.edit')->with('success', 'About updated successfully');
        } catch (Exception $e) {
            return redirect()->route('dashboard.about.edit')->with('error', 'Error updating about: ' . $e->getMessage());
        }
    }
}
