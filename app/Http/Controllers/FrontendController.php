<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $featured = \App\Models\Product::with(['category', 'brand'])->where('status', 1)->where('featured', 1)->take(4)->get();
        $trending = \App\Models\Product::with(['category', 'brand'])->where('status', 1)->where('is_trending', 1)->take(4)->get();
        $newArrivals = \App\Models\Product::with(['category', 'brand'])->where('status', 1)->orderBy('created_at', 'desc')->take(4)->get();
        $categories = \App\Models\Category::take(6)->get();
        
        return view('frontend.index', compact('featured', 'trending', 'newArrivals', 'categories'));
    }

    public function shop(Request $request)
    {
        $query = \App\Models\Product::where('status', 1);

        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('min_price') && $request->min_price != '') {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->has('max_price') && $request->max_price != '') {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->with(['category', 'brand'])->paginate(12);
        $categories = \App\Models\Category::all();

        return view('frontend.shop', compact('products', 'categories'));
    }

    public function productDetails($slug)
    {
        $product = \App\Models\Product::where('slug', $slug)->with(['category', 'brand'])->firstOrFail();
        return view('frontend.product_details', compact('product'));
    }

    public function categoryProducts($slug)
    {
        return $this->shop(new Request(['category' => $slug]));
    }
}
