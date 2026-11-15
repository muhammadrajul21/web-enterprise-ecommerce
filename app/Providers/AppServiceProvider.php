<?php

namespace App\Providers;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Segment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Data navigasi dibagikan ke navbar dan footer.
        $nav = null;

        View::composer(
            ['components.navbar', 'components.footer'],
            function ($view) use (&$nav) {

                $nav ??= [
                    'navSegments' => Segment::where('is_active', true)
                        ->orderBy('id')
                        ->get(['id', 'name', 'slug']),

                    'navCategories' => Category::where('is_active', true)
                        ->orderBy('name')
                        ->get(['id', 'name', 'slug']),
                ];

                $view->with($nav);
            }
        );

        // Jumlah item di ikon Cart.
        View::composer('components.navbar', function ($view) {

            $count = 0;

            if (Auth::check()) {
                $cart = Cart::where('user_id', Auth::id())
                    ->withSum('items', 'quantity')
                    ->first();

                $count = (int) ($cart?->items_sum_quantity ?? 0);
            }

            $view->with('cartCount', $count);
        });

        // Status Wishlist untuk seluruh Product Card.
        $wishlistProductIds = null;

        View::composer(
            'components.product-card',
            function ($view) use (&$wishlistProductIds) {

                $user = Auth::user();

                $isCustomer = $user
                    && $user->role?->name === 'customer';

                if ($wishlistProductIds === null) {
                    $wishlistProductIds = $isCustomer
                        ? $user->wishlistProducts()
                            ->pluck('products.id')
                            ->map(fn ($id) => (int) $id)
                            ->all()
                        : [];
                }

                $product = $view->getData()['product'] ?? null;

                $view->with(
                    'showWishlist',
                    !$user || $isCustomer
                );

                $view->with(
                    'isWishlisted',
                    $isCustomer
                        && $product
                        && in_array(
                            (int) $product->id,
                            $wishlistProductIds,
                            true
                        )
                );
            }
        );
    }
}
