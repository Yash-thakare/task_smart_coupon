@extends('layouts.app')
@section('title','Cart')

<style>
    /* Circle Icon */
    .icon-circle {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: #f1f1f1;

        display: flex;
        align-items: center;
        justify-content: center;

        font-size: 3rem;
        margin: 0 auto 15px;
    }

    /* Empty Cart Circle Card */
    .circle-card {
        width: 300px;
        height: 300px;
        border-radius: 50%;

        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;

        margin: 50px auto;

        background: #fff;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    }
</style>


@section('content')

<h2 class="fw-bold mb-4">🛒 Cart</h2>

@if(empty($summary['items']))

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">

            <div class="card shadow-sm border-0 text-center p-4 circle-card">

                <div class="icon-circle">
                    🛒
                </div>

                <h4 class="text-muted mb-3">
                    Your cart is empty
                </h4>

                <a href="{{ route('products.index') }}"
                    class="btn btn-primary btn-lg">
                    Browse Products
                </a>

            </div>

        </div>
    </div>
</div>

@else

<div class="row g-4">

    {{-- LEFT: Cart Items --}}
    <div class="col-lg-7">

        @foreach($summary['items'] as $item)

        <div class="summary-card p-3 mb-3 d-flex justify-content-between align-items-center">

            <div>
                <h6 class="mb-0 fw-bold">
                    {{ $item['name'] }}
                </h6>

                <small class="text-muted">
                    ₹{{ $item['price'] }}
                    × {{ $item['qty'] }}
                    = ₹{{ number_format($item['line_total'],2) }}

                    @if($item['line_discount'] > 0)
                    <span class="text-success">
                        (−₹{{ $item['line_discount'] }} qty discount)
                    </span>
                    @endif
                </small>
            </div>

            <button
                class="btn btn-sm btn-outline-danger remove-btn"
                data-id="{{ $item['id'] }}">
                ✕
            </button>

        </div>

        @endforeach


        {{-- Clear cart --}}
        <form action="{{ route('cart.clear') }}" method="POST">

            @csrf
            @method('DELETE')

            <button class="btn btn-outline-secondary btn-sm">
                🗑 Clear Cart
            </button>

        </form>

    </div>



    {{-- RIGHT: Price Breakdown --}}
    <div class="col-lg-5">

        <div class="summary-card p-4">

            <h5 class="fw-bold mb-4">
                Order Summary
            </h5>


            <div class="d-flex justify-content-between mb-2">
                <span>Subtotal</span>
                <strong>
                    ₹{{ number_format($summary['subtotal'],2) }}
                </strong>
            </div>



            @if($summary['item_discount'] > 0)

            <div class="d-flex justify-content-between mb-2 discount-row">

                <span>
                    Item Discount (qty ≥ 3)
                </span>

                <span>
                    −₹{{ number_format($summary['item_discount'],2) }}
                </span>

            </div>

            @endif



            @if($summary['cart_discount'] > 0)

            <div class="d-flex justify-content-between mb-2 discount-row">

                <span>
                    Cart Discount (≥ ₹1000)
                </span>

                <span>
                    −₹{{ number_format($summary['cart_discount'],2) }}
                </span>

            </div>

            @endif



            @if($summary['coupon_discount'] > 0)

            <div class="d-flex justify-content-between mb-2 discount-row">

                <span>
                    Coupon ({{ $summary['coupon_applied'] }})

                    <form
                        action="{{ route('coupon.remove') }}"
                        method="POST"
                        class="d-inline">

                        @csrf
                        @method('DELETE')

                        <button
                            class="btn btn-link btn-sm text-danger p-0">
                            ✕
                        </button>

                    </form>

                </span>

                <span>
                    −₹{{ number_format($summary['coupon_discount'],2) }}
                </span>

            </div>

            @endif



            @if($summary['premium_discount'] > 0)

            <div class="d-flex justify-content-between mb-2 discount-row">

                <span>
                    ⭐ Premium Discount (5%)
                </span>

                <span>
                    −₹{{ number_format($summary['premium_discount'],2) }}
                </span>

            </div>

            @endif



            <hr>



            <div class="d-flex justify-content-between mb-2">

                <span>Tax (5%)</span>

                <span>
                    ₹{{ number_format($summary['tax'],2) }}
                </span>

            </div>



            <div class="d-flex justify-content-between mb-3">

                <span>Delivery</span>

                <span>

                    @if($summary['delivery'] == 0)

                    <span class="text-success fw-bold">
                        FREE
                    </span>

                    @else

                    ₹{{ $summary['delivery'] }}

                    @endif

                </span>

            </div>



            <div class="d-flex justify-content-between total-row py-3 mb-4">

                <span>Total</span>

                <span>
                    ₹{{ number_format($summary['total'],2) }}
                </span>

            </div>



            {{-- Coupon Input --}}
            @if(!$summary['coupon_applied'])

            <div class="input-group mb-3">

                <input
                    type="text"
                    id="couponCode"
                    class="form-control coupon-input"
                    placeholder="Enter coupon: SAVE10, FLAT200, BIGSALE">

                <button
                    class="btn btn-primary px-3"
                    id="applyCouponBtn">

                    Apply

                </button>

            </div>

            <div id="couponMsg"></div>

            @endif



            <button class="btn btn-success w-100 py-3 fw-bold">

                ✅ Place Order —
                ₹{{ number_format($summary['total'],2) }}

            </button>

        </div>

    </div>

</div>

@endif

@endsection



@section('scripts')

<script>
    const csrf =
        document.querySelector('meta[name="csrf-token"]').content;



    /* Remove Item */

    document.querySelectorAll('.remove-btn')
        .forEach(btn => {

            btn.addEventListener('click', async () => {

                await fetch('{{ route("cart.remove") }}', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },

                    body: JSON.stringify({
                        product_id: btn.dataset.id
                    })

                });

                location.reload();

            });

        });



    /* Apply Coupon */

    const applyBtn =
        document.getElementById('applyCouponBtn');

    if (applyBtn) {

        applyBtn.addEventListener('click', async () => {

            const code =
                document.getElementById('couponCode')
                .value.trim();

            if (!code) return;

            const res =
                await fetch('{{ route("coupon.apply") }}', {

                    method: 'POST',

                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf
                    },

                    body: JSON.stringify({
                        code
                    })

                });

            const data = await res.json();

            const msg =
                document.getElementById('couponMsg');

            msg.innerHTML =
                `<div class="alert alert-${
        data.success ? 'success' : 'danger'
    } py-2">
        ${data.message}
    </div>`;

            if (data.success) {

                setTimeout(() =>
                    location.reload(), 1000);

            }

        });

    }
</script>

@endsection