<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0">

    <title>Shipping Orders</title>

    <link
        rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link
        rel="stylesheet"
        href="{{ asset('css/staff/dashboard.css') }}">

    <link
        rel="stylesheet"
        href="{{ asset('css/staff/orders.css') }}">

    <link
        rel="stylesheet"
        href="{{ asset('css/staff/shipping.css') }}">
</head>

<body>

    <div class="staff-layout">

        {{-- SIDEBAR --}}
        <aside class="staff-sidebar">

            <div class="sidebar-brand">
                <h2>LIFESTYLE</h2>
                <span>WAREHOUSE PANEL</span>
            </div>


            <nav class="sidebar-menu">

                <a href="{{ route('staff.dashboard') }}">
                    <i class="bi bi-grid"></i>
                    Dashboard
                </a>

                <a href="{{ route('staff.stock.index') }}">
                    <i class="bi bi-box-seam"></i>
                    Stock
                </a>

                <a href="{{ route('staff.orders.processing') }}">
                    <i class="bi bi-box2-heart"></i>
                    Processing
                </a>

                <a
                    href="{{ route('staff.orders.shipping') }}"
                    class="active">
                    <i class="bi bi-truck"></i>
                    Shipping
                </a>

            </nav>


            <div class="sidebar-footer">

                <div class="staff-user">

                    <div class="staff-avatar">
                        {{ strtoupper(
                        substr(auth()->user()->name, 0, 1)
                    ) }}
                    </div>

                    <div>

                        <strong>
                            {{ auth()->user()->name }}
                        </strong>

                        <span>
                            Staff Gudang
                        </span>

                    </div>

                </div>


                <form
                    action="{{ route('logout') }}"
                    method="POST">
                    @csrf

                    <button
                        type="submit"
                        class="logout-button">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </button>

                </form>

            </div>

        </aside>


        {{-- MAIN CONTENT --}}
        <main class="staff-main">

            {{-- HEADER --}}
            <div class="page-header">

                <div>

                    <span class="page-label">
                        WAREHOUSE
                    </span>

                    <h1>
                        Shipping Orders
                    </h1>

                    <p>
                        Kelola pengiriman, perbarui nomor resi, dan pantau
                        status pengiriman pelanggan.
                    </p>

                </div>


                <div class="header-icon">
                    <i class="bi bi-truck"></i>
                </div>

            </div>


            {{-- SUCCESS ALERT --}}
            @if (session('success'))

            <div class="order-alert order-alert-success">

                <i class="bi bi-check-circle"></i>

                {{ session('success') }}

            </div>

            @endif


            {{-- ERROR ALERT --}}
            @if (session('error'))

            <div class="order-alert order-alert-error">

                <i class="bi bi-exclamation-circle"></i>

                {{ session('error') }}

            </div>

            @endif


            {{-- VALIDATION ERROR --}}
            @if ($errors->any())

            <div class="order-alert order-alert-error">

                <i class="bi bi-exclamation-circle"></i>

                <div>

                    @foreach ($errors->all() as $error)

                    <div>
                        {{ $error }}
                    </div>

                    @endforeach

                </div>

            </div>

            @endif


            {{-- FILTER --}}
            <section class="order-filter-card">

                <form
                    action="{{ route('staff.orders.shipping') }}"
                    method="GET"
                    class="order-filter-form">

                    <div class="order-search">

                        <i class="bi bi-search"></i>

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Search order, customer or tracking number...">

                    </div>


                    <select name="status">

                        <option value="">
                            All Status
                        </option>

                        <option
                            value="packing"
                            {{ request('status') === 'packing'
                            ? 'selected'
                            : ''
                        }}>
                            Packing
                        </option>

                        <option
                            value="shipped"
                            {{ request('status') === 'shipped'
                            ? 'selected'
                            : ''
                        }}>
                            Shipped
                        </option>

                        <option
                            value="completed"
                            {{ request('status') === 'completed'
                            ? 'selected'
                            : ''
                        }}>
                            Completed
                        </option>

                    </select>


                    <button
                        type="submit"
                        class="order-filter-button">
                        FILTER
                    </button>


                    @if (
                    request('search')
                    || request('status')
                    )

                    <a
                        href="{{ route('staff.orders.shipping') }}"
                        class="order-reset-button">
                        RESET
                    </a>

                    @endif

                </form>

            </section>


            {{-- SHIPPING LIST --}}
            <section class="processing-card">

                <div class="processing-card-header">

                    <div>

                        <h2>
                            Shipping Queue
                        </h2>

                        <p>
                            {{ $orders->total() }}
                            shipping records
                        </p>

                    </div>

                </div>


                <div class="processing-list">

                    @forelse ($orders as $order)

                    <article class="shipping-order-card">

                        {{-- ORDER HEADER --}}
                        <div class="processing-order-top">

                            <div>

                                <span class="order-label">
                                    ORDER
                                </span>

                                <strong class="order-code">
                                    {{ $order->order_code }}
                                </strong>

                                <span class="order-customer">

                                    {{ $order->user?->name ?? '-' }}

                                    ·

                                    {{ $order->user?->email ?? '-' }}

                                </span>

                            </div>


                            <span
                                class="
                                    shipping-status
                                    shipping-status-{{ $order->status }}
                                ">
                                {{ ucfirst($order->status) }}
                            </span>

                        </div>


                        {{-- DESTINATION + ITEMS --}}
                        <div class="shipping-grid">

                            {{-- DESTINATION --}}
                            <div class="shipping-panel">

                                <span class="shipping-section-label">
                                    DESTINATION
                                </span>

                                <div class="destination-box">

                                    <strong>
                                        {{ $order->recipient_name }}
                                    </strong>

                                    <p>
                                        {{ $order->shipping_address }}
                                    </p>

                                    <p>
                                        {{ $order->shipping_city }},
                                        {{ $order->shipping_province }}
                                        {{ $order->shipping_postal_code }}
                                    </p>

                                    <p>
                                        {{ $order->recipient_phone }}
                                    </p>

                                </div>

                            </div>


                            {{-- ITEMS --}}
                            <div class="shipping-panel">

                                <span class="shipping-section-label">
                                    ORDER ITEMS
                                </span>

                                <div class="shipping-items">

                                    @foreach ($order->items as $item)

                                    <div class="shipping-item">

                                        <div>

                                            <strong>
                                                {{ $item->product_name }}
                                            </strong>

                                            <span>
                                                SKU:
                                                {{ $item->sku ?? '-' }}
                                            </span>

                                        </div>

                                        <div>

                                            <span>
                                                {{ $item->color ?? '-' }}
                                            </span>

                                            <span>
                                                {{ $item->size ?? '-' }}
                                            </span>

                                            <strong>
                                                × {{ $item->quantity }}
                                            </strong>

                                        </div>

                                    </div>

                                    @endforeach

                                </div>

                            </div>

                        </div>


                        {{-- ================================================= --}}
                        {{-- PACKING --}}
                        {{-- ================================================= --}}

                        @if ($order->status === 'packing')

                        <div class="shipping-form-wrapper">

                            <div class="shipping-form-heading">

                                <div>

                                    <span>
                                        SHIPPING INFORMATION
                                    </span>

                                    <h3>
                                        Input Courier & Tracking Number
                                    </h3>

                                    <p>
                                        Masukkan informasi kurir sebelum
                                        barang dikirim ke customer.
                                    </p>

                                </div>

                            </div>


                            <form
                                action="{{ route(
                                        'staff.orders.ship',
                                        $order
                                    ) }}"
                                method="POST"
                                class="shipping-form"
                                onsubmit="
                                        return confirm(
                                            'Mark this order as shipped?'
                                        );
                                    ">

                                @csrf


                                <div class="shipping-form-group">

                                    <label>
                                        Courier
                                    </label>

                                    <input
                                        type="text"
                                        name="courier"
                                        value="{{ old('courier') }}"
                                        placeholder="Example: JNE"
                                        maxlength="100"
                                        required>

                                </div>


                                <div class="shipping-form-group">

                                    <label>
                                        Shipping Service
                                    </label>

                                    <input
                                        type="text"
                                        name="shipping_service"
                                        value="{{ old('shipping_service') }}"
                                        placeholder="Example: REG"
                                        maxlength="100"
                                        required>

                                </div>


                                <div class="shipping-form-group">

                                    <label>
                                        Tracking Number
                                    </label>

                                    <input
                                        type="text"
                                        name="tracking_number"
                                        value="{{ old('tracking_number') }}"
                                        placeholder="Example: JNE123456789"
                                        maxlength="255"
                                        required>

                                </div>


                                <div class="shipping-submit">

                                    <button
                                        type="submit"
                                        class="ship-button">

                                        <i class="bi bi-truck"></i>

                                        MARK AS SHIPPED

                                    </button>

                                </div>

                            </form>

                        </div>


                        {{-- ================================================= --}}
                        {{-- SHIPPED --}}
                        {{-- ================================================= --}}

                        @elseif ($order->status === 'shipped')

                        {{-- SHIPPING INFORMATION --}}
                        <div class="shipped-information">

                            <div>

                                <span>
                                    Courier
                                </span>

                                <strong>
                                    {{ $order->courier ?? '-' }}
                                </strong>

                            </div>


                            <div>

                                <span>
                                    Service
                                </span>

                                <strong>
                                    {{ $order->shipping_service ?? '-' }}
                                </strong>

                            </div>


                            <div>

                                <span>
                                    Tracking Number
                                </span>

                                <strong class="tracking-number">
                                    {{ $order->tracking_number ?? '-' }}
                                </strong>

                            </div>


                            <div>

                                <span>
                                    Shipped At
                                </span>

                                <strong>
                                    {{ $order->shipped_at
                                            ?->format('d M Y, H:i')
                                            ?? '-'
                                        }}
                                </strong>

                            </div>

                        </div>



                        {{-- DELIVERY STATUS --}}
                        <div class="shipping-form-wrapper delivery-confirmation">

                            <div class="shipping-form-heading">
                                <div>
                                    <span>DELIVERY STATUS</span>

                                    <h3>Menunggu Konfirmasi Penerimaan</h3>

                                    <p>
                                        Pesanan sudah dikirim. Staff bertugas memperbarui
                                        informasi pengiriman dan nomor resi. Customer dapat
                                        mengonfirmasi penerimaan mulai tanggal estimasi kedatangan.
                                        Jika barang belum diterima setelah tanggal estimasi tiba,
                                        Customer dapat mengajukan komplain.
                                    </p>
                                </div>
                            </div>

                            <div class="shipped-information">

                                <div>
                                    <span>Kurir</span>
                                    <strong>{{ $order->courier ?? '-' }}</strong>
                                </div>

                                <div>
                                    <span>Layanan Pengiriman</span>
                                    <strong>{{ $order->shipping_service ?? '-' }}</strong>
                                </div>

                                <div>
                                    <span>Nomor Resi</span>
                                    <strong>{{ $order->tracking_number ?? '-' }}</strong>
                                </div>

                                <div>
                                    <span>Estimasi Mulai Tiba</span>
                                    <strong>
                                        {{ $order->estimated_delivery_start?->format('d M Y') ?? '-' }}
                                    </strong>
                                </div>

                                <div>
                                    <span>Estimasi Akhir Tiba</span>
                                    <strong>
                                        {{ $order->estimated_delivery_end?->format('d M Y') ?? '-' }}
                                    </strong>
                                </div>

                            </div>

                            <p>
                                <i class="bi bi-info-circle"></i>
                                Customer dapat mengonfirmasi penerimaan mulai tanggal estimasi kedatangan.

                                Jika Customer belum mengonfirmasi setelah ETA akhir terlewati,
                                Admin dapat menyelesaikan pesanan secara manual dengan bukti foto
                                dari kurir.

                                Jika terdapat komplain aktif, Admin harus meninjau laporan
                                terlebih dahulu sebelum menyelesaikan pesanan.
                            </p>

                        </div>


                        {{-- ================================================= --}}
                        {{-- COMPLETED --}}
                        {{-- ================================================= --}}

                        @elseif ($order->status === 'completed')

                        @php

                        $delivery = $order
                        ->shipmentUpdates
                        ->where(
                        'status',
                        'delivered'
                        )
                        ->sortByDesc(
                        'occurred_at'
                        )
                        ->first();

                        @endphp


                        {{-- COMPLETED INFORMATION --}}
                        <div class="shipped-information">

                            <div>

                                <span>
                                    Courier
                                </span>

                                <strong>
                                    {{ $order->courier ?? '-' }}
                                </strong>

                            </div>


                            <div>

                                <span>
                                    Service
                                </span>

                                <strong>
                                    {{ $order->shipping_service ?? '-' }}
                                </strong>

                            </div>


                            <div>

                                <span>
                                    Tracking Number
                                </span>

                                <strong class="tracking-number">
                                    {{ $order->tracking_number ?? '-' }}
                                </strong>

                            </div>


                            <div>

                                <span>
                                    Completed At
                                </span>

                                <strong>
                                    {{ $order->completed_at
                                            ?->format('d M Y, H:i')
                                            ?? '-'
                                        }}
                                </strong>

                            </div>


                            <div>

                                <span>
                                    Received By
                                </span>

                                <strong>
                                    {{ $delivery?->receiver_name ?? '-' }}
                                </strong>

                            </div>

                        </div>


                        {{-- DELIVERY COMPLETED --}}
                        <div
                            class="
                                    shipping-form-wrapper
                                    delivery-completed
                                ">

                            <div class="shipping-form-heading">

                                <div>

                                    <span>
                                        DELIVERY COMPLETED
                                    </span>

                                    <h3>
                                        Order Successfully Delivered
                                    </h3>


                                    @if ($order->completion_reason === 'customer_confirmed')
                                    <p>
                                        Customer telah mengonfirmasi penerimaan pesanan.
                                        Status pesanan sekarang Completed.
                                    </p>

                                    @elseif ($order->completion_reason === 'admin_manual')

                                    <p>
                                        Pesanan telah diselesaikan secara manual oleh Admin
                                        setelah pemeriksaan bukti pengantaran dari kurir.
                                    </p>

                                    @elseif ($delivery)

                                    <p>
                                        Bukti pengantaran telah tercatat.
                                        Pesanan sudah berstatus Completed.
                                    </p>

                                    @else

                                    <p>
                                        Pesanan ini sudah berstatus Completed.
                                    </p>

                                    @endif
                                </div>

                            </div>


                            @if ($delivery)

                            <div class="delivery-result-grid">

                                <div>

                                    <span>
                                        Received By
                                    </span>

                                    <strong>
                                        {{ $delivery->receiver_name ?? '-' }}
                                    </strong>

                                </div>


                                <div>

                                    <span>
                                        Delivery Location
                                    </span>

                                    <strong>
                                        {{ $delivery->location_name ?? '-' }}
                                    </strong>

                                </div>


                                <div>

                                    <span>
                                        Delivered At
                                    </span>

                                    <strong>
                                        {{ $delivery->occurred_at
                                                    ?->format('d M Y, H:i')
                                                    ?? '-'
                                                }}
                                    </strong>

                                </div>


                                @if (
                                $delivery->latitude
                                && $delivery->longitude
                                )

                                <div>

                                    <span>
                                        Coordinates
                                    </span>

                                    <strong>
                                        {{ $delivery->latitude }},
                                        {{ $delivery->longitude }}
                                    </strong>

                                </div>

                                @endif


                                @if ($delivery->note)

                                <div class="delivery-result-note">

                                    <span>
                                        Delivery Note
                                    </span>

                                    <p>
                                        {{ $delivery->note }}
                                    </p>

                                </div>

                                @endif

                            </div>


                            @if ($delivery->proof_image)

                            <div class="delivery-proof-preview">

                                <span>
                                    BUKTI PENGIRIMAN
                                </span>

                                <a
                                    href="{{ asset(
                                                    'storage/' .
                                                    $delivery->proof_image
                                                ) }}"
                                    target="_blank">

                                    <img
                                        src="{{ asset(
                                                        'storage/' .
                                                        $delivery->proof_image
                                                    ) }}"
                                        alt="Bukti pengiriman">

                                </a>

                            </div>

                            @endif


                            @else

                            <div class="processing-empty">

                                <i class="bi bi-check-circle"></i>

                                <h3>
                                    Order Completed
                                </h3>
                                <p>
                                    @if ($order->completion_reason === 'customer_confirmed')
                                    Customer telah mengonfirmasi penerimaan pesanan.
                                    Status pesanan sekarang Completed.

                                    @elseif ($order->completion_reason === 'admin_manual')
                                    Pesanan telah diselesaikan secara manual oleh Admin
                                    setelah pemeriksaan bukti pengantaran dari kurir.

                                    @else
                                    Pesanan sudah berstatus Completed.
                                    Tidak ada catatan bukti pengiriman pada riwayat ini.
                                    @endif
                                </p>

                            </div>

                            @endif

                        </div>

                        @endif

                    </article>

                    @empty

                    <div class="processing-empty">

                        <i class="bi bi-truck"></i>

                        <h3>
                            No shipping orders
                        </h3>

                        <p>
                            Packed, shipped, and completed orders
                            will appear here.
                        </p>

                    </div>

                    @endforelse

                </div>


                {{-- PAGINATION --}}
                @if ($orders->hasPages())

                <div class="processing-pagination">

                    @if ($orders->onFirstPage())

                    <span class="disabled">

                        <i class="bi bi-arrow-left"></i>

                        Previous

                    </span>

                    @else

                    <a href="{{ $orders->previousPageUrl() }}">

                        <i class="bi bi-arrow-left"></i>

                        Previous

                    </a>

                    @endif


                    <span>

                        Page

                        {{ $orders->currentPage() }}

                        of

                        {{ $orders->lastPage() }}

                    </span>


                    @if ($orders->hasMorePages())

                    <a href="{{ $orders->nextPageUrl() }}">

                        Next

                        <i class="bi bi-arrow-right"></i>

                    </a>

                    @else

                    <span class="disabled">

                        Next

                        <i class="bi bi-arrow-right"></i>

                    </span>

                    @endif

                </div>

                @endif

            </section>

        </main>

    </div>

</body>

</html>