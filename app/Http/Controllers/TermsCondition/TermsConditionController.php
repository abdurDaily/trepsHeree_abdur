<?php

namespace App\Http\Controllers\TermsCondition;

use Exception;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\TermsCondition\TermsCondition;

class TermsConditionController extends Controller
{
    public function edit()
    {
        $termsCondition = TermsCondition::first(); // could be null
        return view('backend.termsCondition.termsCondition_create_edite', compact('termsCondition'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'description' => 'nullable|string',
            // SEO meta
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'meta_keywords' => ['nullable', 'string'],
        ]);

        try {
            $termsCondition = TermsCondition::first() ?? new TermsCondition(); // ✅ create if null

            $termsCondition->description = $request->description;
            // SEO Meta
            $termsCondition->meta_title = $request->meta_title ?? null;
            $termsCondition->meta_description = $request->meta_description ?? null;
            $termsCondition->meta_keywords = $request->meta_keywords ?? null;

            $termsCondition->save();

            return redirect()->route('dashboard.termsCondition.edit')->with('success', 'termsCondition updated successfully');
        } catch (Exception $e) {
            return redirect()->route('dashboard.termsCondition.edit')->with('error', 'Error updating termsCondition: ' . $e->getMessage());
        }
    }
}
