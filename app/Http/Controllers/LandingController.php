<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function contact()
    {
        return view('contact');
    }

    public function product(Product $product)
    {
        return view('product', compact('product'));
    }

    public function home()
    {
        $products = Product::latest()->take(6)->get();
        return view('home', compact('products'));
    }

    public function catalog(Request $request)
    {
        $query = Product::query();

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        if ($request->sort == 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort == 'price_desc') {
            $query->orderBy('price', 'desc');
        } else {
            $query->orderBy('title');
        }

        $products = $query->get();

        return view('catalog', compact('products'));
    }

    public function profile()
    {
        $user = Auth::user();

        $activeOrders = Order::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'processing'])
            ->with(['cart.items'])
            ->latest()
            ->get();

        $recentOrders = Order::where('user_id', $user->id)
            ->with(['cart.items'])
            ->latest()
            ->take(5)
            ->get();

        return view('profile', compact('user', 'activeOrders', 'recentOrders'));
    }

    public function orders()
    {
        $user = Auth::user();

        $orders = Order::where('user_id', $user->id)
            ->with(['cart.items'])
            ->latest()
            ->get();

        return view('orders', compact('orders'));
    }
}