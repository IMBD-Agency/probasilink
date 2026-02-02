<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NrbEstimate;
use App\Models\Country;
use Illuminate\Http\Request;

class NrbEstimateController extends Controller {
    /**
     * Display a listing of NRB estimates.
     */
    public function index() {
        $estimates = NrbEstimate::with('country')->get();
        return view('admin.nrb.index', compact('estimates'));
    }

    /**
     * Show the form for creating a new estimate.
     */
    public function create() {
        $countries = Country::orderBy('name')->get();
        return view('admin.nrb.form', compact('countries'));
    }

    /**
     * Store a newly created estimate in storage.
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'country_id' => 'required|exists:countries,id|unique:nrb_estimates,country_id',
            'estimate_display' => 'required|string|max:255',
            'is_highlighted' => 'boolean',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $validated['coordinates'] = [(float)$validated['lat'], (float)$validated['lng']];
        $validated['is_highlighted'] = $request->has('is_highlighted');

        NrbEstimate::create([
            'country_id' => $validated['country_id'],
            'estimate_display' => $validated['estimate_display'],
            'is_highlighted' => $validated['is_highlighted'],
            'coordinates' => $validated['coordinates'],
        ]);

        return redirect()->route('admin.nrb.index')->with('success', 'Estimate created successfully.');
    }

    /**
     * Show the form for editing the specified estimate.
     */
    public function edit(NrbEstimate $nrbEstimate) {
        $countries = Country::orderBy('name')->get();
        return view('admin.nrb.form', compact('nrbEstimate', 'countries'));
    }

    /**
     * Update the specified estimate in storage.
     */
    public function update(Request $request, NrbEstimate $nrbEstimate) {
        $validated = $request->validate([
            'country_id' => 'required|exists:countries,id|unique:nrb_estimates,country_id,' . $nrbEstimate->id,
            'estimate_display' => 'required|string|max:255',
            'is_highlighted' => 'boolean',
            'lat' => 'required|numeric',
            'lng' => 'required|numeric',
        ]);

        $validated['coordinates'] = [(float)$validated['lat'], (float)$validated['lng']];
        $validated['is_highlighted'] = $request->has('is_highlighted');

        $nrbEstimate->update([
            'country_id' => $validated['country_id'],
            'estimate_display' => $validated['estimate_display'],
            'is_highlighted' => $validated['is_highlighted'],
            'coordinates' => $validated['coordinates'],
        ]);

        return redirect()->route('admin.nrb.index')->with('success', 'Estimate updated successfully.');
    }

    /**
     * Remove the specified estimate from storage.
     */
    public function destroy(NrbEstimate $nrbEstimate) {
        $nrbEstimate->delete();
        return redirect()->route('admin.nrb.index')->with('success', 'Estimate deleted successfully.');
    }

    /**
     * Return all NRB estimates as JSON for the map.
     */
    public function apiIndex() {
        $estimates = NrbEstimate::with('country')->get();

        // Transform data for frontend compatibility
        $mapped = $estimates->map(function ($estimate) {
            return [
                'country_code' => $estimate->country->iso,
                'country_name' => $estimate->country->name,
                'estimate_display' => $estimate->estimate_display,
                'is_highlighted' => $estimate->is_highlighted,
                'coordinates' => $estimate->coordinates,
            ];
        });

        return response()->json($mapped);
    }
}
