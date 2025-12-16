<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Cart;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserDashboardController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::with('products')->get();

        $cartItems = Cart::with('product')
            ->where('user_id', Auth::id())
            ->get();

        $total = $cartItems->sum(fn ($item) =>
            $item->qty * ($item->product->price ?? 0)
        );

        $profile = UserProfile::where('user_id', Auth::id())->first();

        return view('user.dashboard', compact(
            'categories',
            'cartItems',
            'total',
            'profile'
        ));
    }
}
