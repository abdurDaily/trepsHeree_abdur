<?php

namespace App\Http\Controllers\Backend\Settings;

use App\Http\Controllers\Controller;
use App\Models\FooterCommonLink;
use App\Models\FooterInfo;
use App\Models\FooterSocial;
use Illuminate\Http\Request;

class FooterSettingController extends Controller
{
    // Show the social links form
    public function footer_social()
    {
        $social = FooterSocial::first();
        return view('backend.seetings.footer-setting', compact('social'));
    }


    // Save or update social links
    public function footer_social_update(Request $request)
    {
        // Only allow these fields
        $fields = [
            'facebook',
            'twitter',
            'instagram',
            'linkedin',
            'youtube',
            'pinterest',
            'tiktok',
            'snapchat',
            'github',
            'reddit'
        ];

        FooterSocial::updateOrCreate(
            ['id' => 1],           // always single row
            $request->only($fields) // update with request data
        );

        return redirect()->back()->with('success', 'Social links saved successfully.');
    }


    public function footer_common_links()
    {
        $footerCommonLink = FooterCommonLink::first();
        return view('backend.seetings.footer_links', compact('footerCommonLink'));
    }

    public function footer_common_links_update(Request $request)
    {
        $validated = $request->validate([
            'links' => 'nullable|array',
            'links.*.title' => 'required|string|max:255',
            'links.*.url' => 'required|url',
        ]);

        $footerCommonLink = FooterCommonLink::firstOrCreate(['id' => 1]);
        $footerCommonLink->update([
            'links' => $validated['links'] ?? [],
        ]);

        return back()->with('success', 'Common footer links updated successfully!');
    }



    /**
     * Show the footer general settings form.
     */
    public function footer_general()
    {
        // Always get the first row, or null if not exists
        $footerSetting = FooterInfo::first();
        return view('backend.seetings.footer_general', compact('footerSetting'));
    }

    /**
     * Update footer general settings.
     */
    public function footer_general_update(Request $request)
    {
        $footerInfo = FooterInfo::first() ?? new FooterInfo();

        $request->validate([
            'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'logo_width' => 'nullable|string|max:50', // px, %, em allowed
            'short_description' => 'nullable|string|max:150',
            'our_company' => 'nullable|array',
            'our_company.*.title' => 'nullable|string|max:255',
            'our_company.*.link' => 'nullable|url|max:255',
            'emails' => 'nullable|array',
            'emails.*' => 'nullable|email',
            'contact_numbers' => 'nullable|array',
            'contact_numbers.*' => 'nullable|string|max:50',
            'location' => 'nullable|string',
            'whatsapp_number' => 'nullable|string|max:50',
            'whatsapp_message' => 'nullable|string|max:255',
        ]);

        // ✅ Handle Logo Upload
        if ($request->hasFile('logo')) {
            if ($footerInfo->logo && file_exists(public_path($footerInfo->logo))) {
                unlink(public_path($footerInfo->logo));
            }
            $file = $request->file('logo');
            $filename = 'footer_logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/footer'), $filename);
            $footerInfo->logo = 'uploads/footer/' . $filename;
        }

        // ✅ Save other fields
        $footerInfo->logo_width = $request->logo_width;
        $footerInfo->short_description = $request->short_description;
        $footerInfo->our_company = $request->our_company ? array_values($request->our_company) : null;
        $footerInfo->emails = $request->emails ? array_values($request->emails) : null;
        $footerInfo->contact_numbers = $request->contact_numbers ? array_values($request->contact_numbers) : null;
        $footerInfo->location = $request->location;
        $footerInfo->whatsapp_number = $request->whatsapp_number;
        $footerInfo->whatsapp_message = $request->whatsapp_message;

        $footerInfo->save();

        return back()->with('success', 'Footer Info updated successfully!');
    }
}
