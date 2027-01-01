<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    // Display seller profile
    public function edit()
    {
        $profile = auth()->user()->sellerProfile;

        return view('seller.profile.edit', compact('profile'));
    }

    // Update seller profile
    public function update(Request $request)
    {
        $profile = auth()->user()->sellerProfile;

        $validated = $request->validate([
            'store_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string|max:1000',
            'monthly_revenue_target' => 'required|numeric|min:1|max:9999999999.99',
        ]);

        $profile->update($validated);

        return redirect()
            ->route('seller.profile.edit')
            ->with('success', 'Store profile updated successfully!');
    }
}