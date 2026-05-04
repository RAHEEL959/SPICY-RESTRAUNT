<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller {
    public function update(Request $request) {
        $user = auth()->user();
        if ($request->hasFile('image')) {
            if ($user->profile_image) Storage::disk('public')->delete($user->profile_image);
            $user->profile_image = $request->file('image')->store('profiles', 'public');
        }
        $user->update($request->only(['name', 'mobile', 'address']));
        return response()->json(['message' => 'Profile Updated', 'user' => $user]);
    }

    public function getHistory() {
        $orders = Order::with('items.product')->where('user_id', auth()->id())->latest()->get();
        return response()->json($orders);
    }

    public function getFavourites() {
        return response()->json(auth()->user()->favourites()->get());
    }

    public function toggleFavourite(Request $request) {
        $user = auth()->user();
        $productId = $request->product_id;
        
        if ($user->favourites()->where('product_id', $productId)->exists()) {
            $user->favourites()->detach($productId);
            return response()->json(['message' => 'Removed from favourites']);
        }
        
        $user->favourites()->attach($productId);
        return response()->json(['message' => 'Added to favourites']);
    }
}