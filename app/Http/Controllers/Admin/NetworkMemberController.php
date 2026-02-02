<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NetworkMember;
use Illuminate\Http\Request;

class NetworkMemberController extends Controller {
    /**
     * Display a listing of network members.
     */
    public function index() {
        $members = NetworkMember::with('country')->latest()->get();
        return view('admin.members.index', compact('members'));
    }

    /**
     * Remove the specified member from storage.
     */
    public function destroy(NetworkMember $networkMember) {
        $networkMember->delete();
        return redirect()->route('admin.members.index')->with('success', 'Member removed successfully.');
    }
}
