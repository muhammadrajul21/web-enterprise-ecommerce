
@extends('layouts.store')

@section('title', 'My Wishlist')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pages/wishlist.css') }}">
@endpush

@section('content')

<section class="wishlist-page">
    <div class="wishlist-container">

        <header class="wishlist-header">
            <span>YOUR COLLECTION</span>
            <h1>My Wishlist</h1>
            <p>
                Your saved favorites, all in one place.
            </p>
        </header>

        @if(session('success'))
            <div class="wishlist-alert wishlist-success">
                <i class="bi bi-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="wishlist-alert wishlist-error">
                <i class="bi bi-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($products->isEmpty())

            <div class="wishlist-empty">
                <i class="bi bi-heart"></i>
                <h2>Your wishlist is empty</h2>
                <p>
                    Save products you love and find them here later.
                </p>

                <a href="{{ route('catalog.preview') }}">
                    EXPLORE PRODUCTS
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

        @else

            <div class="wishlist-toolbar">
                <span>
                    {{ $products->total() }}
                    {{ $products->total() === 1 ? 'PRODUCT' : 'PRODUCTS' }}
                    SAVED
                </span>
            </div>

            <div class="wishlist-grid">

                @foreach($products as $product)

                    @php
                        $images = $product->images
                            ->sortBy([
                                ['is_primary', 'desc'],
                                ['sort_order', 'asc'],
                            ])
                            ->filter(function ($image) {
                                return $image->image_path
                                    && file_exists(
                                        public_path($image->image_path)
                                    );
                            })
                            ->values();

                        $image = $images->first();

                        $activeVariants = $product->variants
                            ->where('status', 'active');

                        $minPrice = $activeVariants->isNotEmpty()
                            ? $activeVariants->min('price')
                            : null;

                        $totalStock = $activeVariants->sum('stock');

                        $unavailable =
                            $product->status !== 'active'
                            || $activeVariants->isEmpty()
                            || $totalStock < 1;
                    @endphp

                    <article class="wishlist-card">

                        <div class="wishlist-image">

                            @if($image)
                                <img
                                    src="{{ asset($image->image_path) }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                >
                            @else
                                <div class="wishlist-image-placeholder">
                                    <i class="bi bi-image"></i>
                                </div>
                            @endif

                            @if($unavailable)
                                <span class="wishlist-soldout">
                                    UNAVAILABLE
                                </span>
                            @endif

                            <form
                                action="{{ route(
                                    'customer.wishlist.destroy',
                                    $product->id
                                ) }}"
                                method="POST"
                                class="wishlist-remove-form"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    aria-label="Remove {{ $product->name }} from wishlist"
                                    title="Remove from Wishlist"
                                    onclick="return confirm('Remove this product from Wishlist?');"
                                >
                                    <i class="bi bi-heart-fill"></i>
                                </button>
                            </form>

                        </div>

                        <div class="wishlist-info">

                            <span class="wishlist-category">
                                {{ $product->category?->name ?? 'PRODUCT' }}
                            </span>

                            <h2>{{ $product->name }}</h2>

                            <div class="wishlist-price">
                                @if($minPrice !== null)
                                    Rp {{ number_format(
                                        $minPrice,
                                        0,
                                        ',',
                                        '.'
                                    ) }}
                                @else
                                    <span>Price unavailable</span>
                                @endif
                            </div>

                            <p class="wishlist-stock">
                                @if($unavailable)
                                    <i class="bi bi-x-circle"></i>
                                    Currently unavailable
                                @else
                                    <i class="bi bi-check-circle"></i>
                                    {{ $totalStock }} items available
                                @endif
                            </p>

                            @if($product->status === 'active')
                                <a
                                    href="{{ route(
                                        'product.detail',
                                        $product->slug
                                    ) }}"
                                    class="wishlist-view-button"
                                >
                                    VIEW PRODUCT
                                    <i class="bi bi-arrow-right"></i>
                                </a>
                            @else
                                <button
                                    type="button"
                                    class="wishlist-view-button"
                                    disabled
                                >
                                    PRODUCT UNAVAILABLE
                                </button>
                            @endif

                        </div>

                    </article>

                @endforeach

            </div>

            <div class="wishlist-pagination">
                {{ $products->links() }}
            </div>

        @endif

        <div class="wishlist-back">
            <a href="{{ route('catalog.preview') }}">
                <i class="bi bi-arrow-left"></i>
                Continue Shopping
            </a>
        </div>

    </div>
</section>

@endsection
