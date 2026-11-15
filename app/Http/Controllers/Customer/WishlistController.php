<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Menampilkan Wishlist Customer.
     */
    public function index()
    {
        $products = auth()->user()
            ->wishlistProducts()
            ->with([
                'category',
                'images',
                'variants',
            ])
            ->orderByPivot('created_at', 'desc')
            ->paginate(12);

        return view(
            'customer.wishlist.index',
            compact('products')
        );
    }

    /**
     * Menambahkan produk ke Wishlist.
     */
    public function store(Product $product)
    {
        if ($product->status !== 'active') {
            return back()->with(
                'error',
                'Produk sedang tidak tersedia.'
            );
        }

        $wishlist = auth()->user()->wishlistProducts();

        if ($wishlist->where('products.id', $product->id)->exists()) {
            return back()->with(
                'success',
                'Produk sudah ada di Wishlist.'
            );
        }

        $wishlist->attach($product->id);

        return back()->with(
            'success',
            'Produk berhasil ditambahkan ke Wishlist.'
        );
    }

    /**
     * Menghapus produk dari Wishlist.
     */
    public function destroy(Product $product)
    {
        auth()->user()
            ->wishlistProducts()
            ->detach($product->id);

        return back()->with(
            'success',
            'Produk berhasil dihapus dari Wishlist.'
        );
    }
}
