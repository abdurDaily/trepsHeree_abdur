<?php

namespace App\Http\Controllers\Backend\TrackerSettings;

use App\Http\Controllers\Controller;
use App\Models\TrackerSetting;
use Illuminate\Http\Request;

class TrackerController extends Controller
{
    /**
     * Show tracker settings form
     */
    public function index()
    {
        $tracker = TrackerSetting::first(); // single-row settings
        return view('backend.tracker_settings.index', compact('tracker'));
    }

    /**
     * Store or update tracker settings
     */
    public function storeOrUpdate(Request $request)
    {
        $request->validate([
            'google_tag_manager_id' => 'nullable|string|max:255',
            'fb_dataset_id'         => 'nullable|string|max:255',
            'fb_access_token'       => 'nullable|string',
            'fb_catalog'            => 'nullable|string|max:255',
            'fb_test_event'         => 'nullable|string',
        ]);

        $tracker = TrackerSetting::firstOrNew(); // single-row settings
        $tracker->fill($request->only([
            'google_tag_manager_id',
            'fb_dataset_id',
            'fb_access_token',
            'fb_catalog',
            'fb_test_event',
        ]));

        $tracker->save();

        return redirect()->route('dashboard.footer.tracker.settings')
                         ->with('success', 'Tracker settings updated successfully.');
    }
}
