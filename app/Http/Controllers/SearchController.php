<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function suggestions(Request $request)
    {
        $query = $request->get('q');
        // In production, query the Product model
        $suggestions = [
            ['title' => 'Premium Luxury Watch', 'slug' => 'premium-luxury-watch'],
            ['title' => 'Handcrafted Leather Bag', 'slug' => 'leather-bag'],
        ];
        return response()->json($suggestions);
    }
}
