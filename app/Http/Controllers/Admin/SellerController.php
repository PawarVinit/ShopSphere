<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SellerProfile;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    // Display all sellers
    public function index()
    {
        $sellers = SellerProfile::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.sellers.index', compact('sellers'));
    }

    // Approve or reject seller
    public function updateStatus(Request $request, SellerProfile $seller)
    {
        $validated = $request->validate([
            'approval_status' => 'required|in:approved,rejected',
        ]);

        $seller->update([
            'approval_status' => $validated['approval_status'],
        ]);

        return redirect()
            ->route('admin.sellers.index')
            ->with('success', 'Seller status updated successfully!');
    }
}