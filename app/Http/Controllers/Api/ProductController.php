<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class ProductController extends Controller
{
    // Powers the Home Screen
    public function index()
    {
        return response()->json([
            'categories' => Category::all(),
            'popular_items' => Product::where('is_popular', true)->take(10)->get(),
            'recommended' => Product::inRandomOrder()->take(5)->get(),
        ]);
    }

    // Powers the Search Screen
    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return response()->json([]);
        }

        $products = Product::where('name', 'LIKE', "%{$query}%")
            ->orWhereHas('category', function($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })
            ->get();

        return response()->json($products);
    }

    // Powers the Product Detail Screen (with Reviews)
    public function show($id)
    {
        $product = Product::with([
            'category', 
            'reviews' => function($query) {
                $query->latest()->take(5); // Load the 5 most recent reviews
            },
            'reviews.user:id,name,profile_image' // Only pull public user data
        ])->findOrFail($id);

        // Calculate average rating dynamically
        $averageRating = $product->reviews->avg('rating') ?? 0;

        return response()->json([
            'product' => $product,
            'average_rating' => round($averageRating, 1),
            'total_reviews' => $product->reviews->count()
        ]);
    }
}