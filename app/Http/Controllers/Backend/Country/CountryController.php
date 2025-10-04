<?php

namespace App\Http\Controllers\Backend\Country;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Country\Country;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class CountryController extends Controller
{
    public function index()
    {
        $countries = Country::latest()->get();
        return view('backend.country.index', compact('countries'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'country_name' => 'required|string|max:100|unique:countries,country_name',
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('countries', 'public')
            : null;

        $country = Country::create([
            'created_by' => Auth::id() ?? 1,
            'country_name' => $request->country_name,
            'slug' => Str::slug($request->country_name),
            'image' => $imagePath,
            'img_alt_text' => $request->img_alt_text,
            'status' => $request->status ?? 1,
            'feature' => $request->feature ?? 0,
            'meta_title' => $request->meta_title,
            'meta_keywords' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
        ]);

        return response()->json(['success' => true, 'data' => $country]);
    }

    public function update(Request $request, $id)
    {
        $country = Country::findOrFail($id);

        $request->validate([
            'country_name' => 'required|string|max:100|unique:countries,country_name,' . $id,
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = $country->image;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('countries', 'public');
        }

        $country->update([
            'country_name' => $request->country_name,
            'slug' => $request->slug ?? Str::slug($request->country_name),
            'image' => $imagePath,
            'img_alt_text' => $request->img_alt_text,
            'status' => $request->status ?? 1,
            'feature' => $request->feature ?? 0,
            'meta_title' => $request->meta_title,
            'meta_keywords' => $request->meta_keywords,
            'meta_description' => $request->meta_description,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Country updated successfully!',
            'data' => $country
        ]);
    }

    public function destroy($id)
    {
        $country = Country::findOrFail($id);
        $country->delete();

        return response()->json([
            'success' => true,
            'message' => 'Country deleted successfully'
        ]);
    }
}
