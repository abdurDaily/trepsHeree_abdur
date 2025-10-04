<?php

namespace App\Http\Controllers\Backend\Banner;

use Exception;
use App\Helpers\HelperClass;
use Illuminate\Http\Request;
use App\Models\Banner\Banner;
use App\Http\Controllers\Controller;

class BannerController extends Controller
{
    public function edit()
    {
        $banner = Banner::first(); // fetch first banner (null if not exists)
        return view('backend.banner.banner_create_edite', compact('banner'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'colortitle' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:255',
            'thumbnail_alt_text' => 'nullable|string|max:250',
            'thumbnail' => 'nullable|mimes:png,jpg,jpeg,webp|max:1024',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        try {
            $banner = Banner::first() ?? new Banner(); // create if none exists

            $banner->title = $request->title;
            $banner->colortitle = $request->colortitle;
            $banner->summary = $request->summary;
            $banner->thumbnail_alt_text = $request->thumbnail_alt_text;
            $banner->thumbnail = HelperClass::image_uploader($request, 'thumbnail', $banner, 'banner');

            // SEO Meta
            $banner->meta_title = $request->meta_title ?? null;
            $banner->meta_description = $request->meta_description ?? null;
            $banner->meta_keywords = $request->meta_keywords ?? null;

            $banner->save();

            // toast('Banner updated successfully', 'success');
        } catch (Exception $e) {
            dd($e->getMessage());
            // toast('Error updating banner', 'error');
        }

        return redirect()->route('dashboard.banner.edit');
    }
}
