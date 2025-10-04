<?php

namespace App\Http\Controllers\Backend\Duration;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\Duration\Duration;
use App\Http\Controllers\Controller;

class DurationController extends Controller
{
    //* INDEX
    public function index()
    {
        $durations = Duration::latest()->get();
        return view('backend.duration.store', compact('durations'));
    }

    //* STORE
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:durations,name',
            'status' => 'required|boolean',
        ]);

        $duration = new Duration();
        $duration->name = $validated['name'];
        $duration->slug = Str::slug($validated['name']);
        $duration->status = $validated['status'];
        $duration->save();

        return redirect()->route('dashboard.duration.index')->with('success', 'Duration created successfully!');
    }

    //* EDIT
    public function edit($id)
    {
        $duration = Duration::findOrFail($id);
        $durations = Duration::latest()->get();
        return view('backend.duration.store', compact('duration', 'durations'));
    }

    //* UPDATE
    public function update(Request $request, $id)
    {
        $duration = Duration::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:durations,name,'.$duration->id,
            'status' => 'required|boolean',
        ]);

        $duration->name = $validated['name'];
        $duration->slug = Str::slug($validated['name']);
        $duration->status = $validated['status'];
        $duration->save();

        return redirect()->route('dashboard.duration.index')->with('success', 'Duration updated successfully!');
    }

    //* DESTROY
    public function destroy($id)
    {
        $duration = Duration::findOrFail($id);
        $duration->delete();
        return redirect()->route('dashboard.duration.index')->with('success', 'Duration deleted successfully!');
    }
}
