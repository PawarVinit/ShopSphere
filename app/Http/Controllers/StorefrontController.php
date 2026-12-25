<?php

namespace App\Http\Controllers;

use App\Models\SellerProfile;

class StorefrontController extends Controller
{
    public function show(SellerProfile $sellerProfile)
    {
        // Only approved sellers can have a public store
        abort_unless(
            $sellerProfile->approval_status === 'approved',
            404
        );

        // Get approved and active products
        $products = $sellerProfile->products()
            ->where('status', 'active')
            ->where('approval_status', 'approved')
            ->latest()
            ->paginate(12);

        return view('storefront.show', compact(
            'sellerProfile',
            'products'
        ));
    }
}