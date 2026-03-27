@extends('layouts.app')

@section('title', 'Products')

@section('content')



<!-- <style>

</style> -->



<h2>🛍 Our Products</h2>

{{-- Premium Toggle --}}
<!-- <form action="{{ route('premium.toggle') }}" method="POST">
    @csrf
    <button>
        {{ session('is_premium') ? 'Disable Premium' : 'Activate Premium' }}
    </button>
</form> -->

{{-- Weekend Check --}}
@php
$isWeekend = in_array(now()->dayOfWeek, [0,6]);
@endphp

@if($isWeekend)
<p style="color: orange;">⚡ Weekend Pricing +10%</p>
@endif

<div class="row">

    @foreach($products as $product)

    @php
    $price = $product->getEffectivePrice();
    $outOfStock = $product->stock == 0;
    @endphp

    <div class="col-md-4">
        <div class="card" style="padding: 15px; margin-bottom: 10px;">

            <h4>{{ $product->name }}</h4>
            <p>{{ $product->description }}</p>

            {{-- Price --}}
            <p>
                ₹{{ number_format($price, 2) }}
                @if($isWeekend)
                <small style="text-decoration: line-through;">
                    ₹{{ $product->price }}
                </small>
                @endif
            </p>

            {{-- Stock --}}
            @if($outOfStock)
            <p style="color:red;">Out of Stock</p>
            @else
            <p style="color:green;">{{ $product->stock }} Available</p>

            {{-- Quantity --}}
            <input type="number"
                id="qty-{{ $product->id }}"
                value="1"
                min="1"
                max="{{ $product->stock }}">
            {{-- Add to Cart --}}
            <button class="add-to-cart-btn" data-id="{{ $product->id }}">
                Add to Cart
            </button>
            @endif

        </div>
    </div>

    @endforeach

</div>

@endsection


@section('scripts')
<script>
    document.addEventListener("DOMContentLoaded", () => {


        document.addEventListener("click", function(e) {
            const btn = e.target.closest(".add-to-cart-btn");

            if (btn) {
                const id = btn.dataset.id;
                addToCart(id, btn);
            }
        });

    });



    async function addToCart(id, button = null) {
        const qtyInput = document.getElementById(`qty-${id}`);
        const cartCountEl = document.getElementById('cart-count');

        if (!qtyInput) return showToast('Quantity not found', true);

        const qty = parseInt(qtyInput.value) || 1;

        try {

            if (button) {
                button.disabled = true;
                button.innerText = "Adding...";
            }

            const response = await fetch("{{ route('cart.add') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    product_id: id,
                    qty: qty
                })
            });

            if (!response.ok) throw new Error("Network error");

            const data = await response.json();

            let timerInterval;
            Swal.fire({
                title: "Added to Cart!",
                html: "I will close in <b></b> milliseconds.",
                timer: 2000,
                timerProgressBar: true,
                didOpen: () => {
                    Swal.showLoading();
                    const timer = Swal.getPopup().querySelector("b");
                    timerInterval = setInterval(() => {
                        timer.textContent = `${Swal.getTimerLeft()}`;
                    }, 100);
                },
                willClose: () => {
                    clearInterval(timerInterval);
                }
            }).then((result) => {

                if (result.dismiss === Swal.DismissReason.timer) console.log("I was closed by the timer");
            });

            if (data.success) {

                if (cartCountEl) {
                    cartCountEl.innerText = data.cart_count;
                }
                window.location.reload();

                updateCartUI(data);
            }

        } catch (error) {
            console.error(error);
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Something went wrong!'
            });
        } finally {
            if (button) {
                button.disabled = false;
                button.innerText = "Add to Cart";
            }
        }
    }


    function updateCartUI(data) {
        if (data.cart_html) {
            const cartContainer = document.getElementById('cart-container');
            if (cartContainer) {
                cartContainer.innerHTML = data.cart_html;
            }
        }

        if (data.subtotal) {
            const subtotalEl = document.getElementById('cart-subtotal');
            if (subtotalEl) {
                subtotalEl.innerText = `₹${data.subtotal}`;
            }
        }

        if (data.total) {
            const totalEl = document.getElementById('cart-total');
            if (totalEl) {
                totalEl.innerText = `₹${data.total}`;
            }
        }
    }


    function showToast(message, isError = false) {
        const toast = document.createElement('div');
        toast.innerText = message;

        toast.style.position = 'fixed';
        toast.style.bottom = '20px';
        toast.style.right = '20px';
        toast.style.padding = '10px 15px';
        toast.style.background = isError ? 'red' : 'green';
        toast.style.color = '#fff';
        toast.style.borderRadius = '5px';

        document.body.appendChild(toast);

        setTimeout(() => toast.remove(), 3000);
    }
</script>
@endsection