<?php

namespace App\Http\Controllers;

use App\Models\NetworkMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NetworkMemberController extends Controller {
    /**
     * Store a newly created network member in storage.
     */
    public function store(Request $request) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:network_members,email',
            'phone' => 'nullable|string|max:20',
            'country_code' => 'required|string|size:2|exists:countries,iso',
            'city' => 'nullable|string|max:255',
            'profession' => 'nullable|string|max:255',
            'purpose' => 'required|in:networking,business,social,other',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $country = \App\Models\Country::where('iso', $request->country_code)->first();

            $member = NetworkMember::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'country_id' => $country->id,
                'city' => $request->city,
                'profession' => $request->profession,
                'purpose' => $request->purpose,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Welcome to the network! Your registration has been successful.',
                'data' => $member
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong. Please try again later.'
            ], 500);
        }
    }
}
