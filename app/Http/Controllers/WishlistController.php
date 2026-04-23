<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class WishlistController extends Controller
{
       public function index()
    {
        $ids = session('wishlist', []);
        $products = Product::whereIn('id', $ids)->get();

        return view('wishlist.index', compact('products'));
    }

    public function add($id)
    {
        $wishlist = session()->get('wishlist', []);

        if (!in_array($id, $wishlist)) {
            $wishlist[] = $id;
        }

        session(['wishlist' => $wishlist]);

        if (request()->expectsJson()) {
            return response()->json([
                'status' => 'added',
                'count' => count($wishlist)
            ]);
        }

        return back();
    }

    public function remove($id)
    {
        $wishlist = session()->get('wishlist', []);

        $wishlist = array_diff($wishlist, [$id]);

        session(['wishlist' => $wishlist]);

        if (request()->expectsJson()) {
            return response()->json([
                'status' => 'removed',
                'count' => count($wishlist)
            ]);
        }

        return back();
    }
}
