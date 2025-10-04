<?php

namespace App\Http\Controllers\Backend\SeoSettings;

use App\Models\MetaTag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SeoSettingController extends Controller
{
    public function index(Request $request)
    {
        $pageSlug = $request->query('page'); // optional page-specific SEO
        $seo = $pageSlug ? MetaTag::firstOrNew(['page_slug' => $pageSlug]) : MetaTag::first();
        return view('backend.seo_settings.meta', compact('seo', 'pageSlug'));
    }

    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'page_slug'           => 'nullable|string|max:255',
            'meta_author'         => 'nullable|string|max:255',
            'meta_title'          => 'nullable|string|max:255',
            'meta_description'    => 'nullable|string',
            'meta_keywords'       => 'nullable|string',
            'og_title'            => 'nullable|string|max:255',
            'og_site_name'        => 'nullable|string|max:255',
            'og_description'      => 'nullable|string',
            'og_image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'og_url'              => 'nullable|url|max:2048',
            'og_type'             => 'nullable|string|max:50',
            'twitter_card'        => 'nullable|string|max:50',
            'twitter_title'       => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string',
            'twitter_image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'canonical_url'       => 'nullable|url|max:2048',
            'robots_directives'   => 'nullable|string|max:255',
        ]);

        $pageSlug = $request->page_slug ?? null;

        $seo = $pageSlug
            ? MetaTag::firstOrNew(['page_slug' => $pageSlug])
            : MetaTag::firstOrNew();

        $seo->fill($request->except(['og_image', 'twitter_image']));

        // OG Image
        if ($request->hasFile('og_image')) {
            if ($seo->og_image_path && file_exists(public_path($seo->og_image_path))) {
                unlink(public_path($seo->og_image_path));
            }

            $ogFile = $request->file('og_image');
            $fileName = time() . '_' . $ogFile->getClientOriginalName();
            $ogFile->move(public_path('uploads/og'), $fileName);
            $seo->og_image_path = 'uploads/og/' . $fileName;
        }

        // Twitter Image
        if ($request->hasFile('twitter_image')) {
            if ($seo->twitter_image_path && file_exists(public_path($seo->twitter_image_path))) {
                unlink(public_path($seo->twitter_image_path));
            }

            $twFile = $request->file('twitter_image');
            $fileName = time() . '_' . $twFile->getClientOriginalName();
            $twFile->move(public_path('uploads/twitter'), $fileName);
            $seo->twitter_image_path = 'uploads/twitter/' . $fileName;
        }

        $seo->save();

        return redirect()->route('dashboard.footer.seo.settings', ['page' => $pageSlug])
                         ->with('success', 'SEO settings saved successfully.');
    }
}
