<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    const CART_KEY = 'cart';

    // ─────────────────────────── CART CRUD ───────────────────────────

    public function getCart(): array
    {
        return Session::get(self::CART_KEY, []);
    }





    public function addItem(int $productId, int $qty): array
    {
        // Edge case: negative or zero quantity
        if ($qty <= 0) {
            return ['success' => false, 'message' => 'Quantity must be at least 1.'];
        }

        $product = Product::find($productId);
        if (!$product) {
            return ['success' => false, 'message' => 'Product not found.'];
        }

        // Edge case: out of stock
        if ($product->stock === 0) {
            return ['success' => false, 'message' => 'Product is out of stock.'];
        }

        $cart = $this->getCart();

        // Inventory validation — total requested vs stock
        $existingQty = $cart[$productId]['qty'] ?? 0;
        $totalQty = $existingQty + $qty;
        if ($totalQty > $product->stock) {
            return [
                'success' => false,
                'message' => "Only {$product->stock} in stock. You already have {$existingQty} in cart.",
            ];
        }

        // Duplicate product — merge quantities
        if (isset($cart[$productId])) {
            $cart[$productId]['qty'] = $totalQty;
        } else {
            $cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->getEffectivePrice(),
                'qty' => $qty,
                'stock' => $product->stock,
            ];
        }

        Session::put(self::CART_KEY, $cart);
        return ['success' => true, 'message' => 'Item added to cart!'];
    }





    public function removeItem(int $productId): void
    {
        $cart = $this->getCart();
        unset($cart[$productId]);
        Session::put(self::CART_KEY, $cart);
    }






    public function clearCart(): void
    {
        Session::forget([self::CART_KEY, 'coupon']);
    }

    // ─────────────────────── COUPON LOGIC ────────────────────────────

    public function applyCoupon(string $code): array
    {
        $coupon = Coupon::where('code', strtoupper(trim($code)))->first();

        if (!$coupon) {
            return ['success' => false, 'message' => 'Invalid coupon code.'];
        }

        // Only one coupon allowed (unless combinable)
        $existing = Session::get('coupon');
        if ($existing && !$coupon->is_combinable) {
            return ['success' => false, 'message' => 'Only one coupon can be applied.'];
        }

        Session::put('coupon', $coupon->toArray());
        return ['success' => true, 'message' => "Coupon '{$coupon->code}' applied!"];
    }

    public function removeCoupon(): void
    {
        Session::forget('coupon');
    }

    // ─────────────────────── PRICE CALCULATION ────────────────────────

    public function calculate(bool $isPremium = false): array
    {
        $cart = $this->getCart();

        // Edge case: empty cart
        if (empty($cart)) {
            return $this->emptyResult();
        }

        // ── STEP 1: Subtotal + Per-Item Discount ──────────────────────────
        $subtotal = 0;
        $itemDiscount = 0;
        $items = [];

        foreach ($cart as $item) {
            $lineTotal = $item['price'] * $item['qty'];
            $lineDiscount = 0;

            // Item discount: qty >= 3 → 10% off that line
            if ($item['qty'] >= 3) {
                $lineDiscount = $lineTotal * 0.10;
            }

            $subtotal += $lineTotal;
            $itemDiscount += $lineDiscount;

            $items[] = array_merge($item, [
                'line_total' => round($lineTotal, 2),
                'line_discount' => round($lineDiscount, 2),
            ]);
        }

        // ── STEP 2: Cart Discount ─────────────────────────────────────────
        $cartDiscount = $subtotal >= 1000 ? 100 : 0;

        // ── STEP 3: After basic discounts ─────────────────────────────────
        $afterDiscounts = $subtotal - $itemDiscount - $cartDiscount;

        // ── STEP 4: Coupon Discount ───────────────────────────────────────
        $couponDiscount = 0;
        $couponData = Session::get('coupon');
        if ($couponData) {
            $coupon = new Coupon($couponData);
            $couponDiscount = $coupon->calculateDiscount($afterDiscounts);
        }

        // ── STEP 5: Premium user extra 5% ────────────────────────────────
        $premiumDiscount = 0;
        if ($isPremium) {
            $premiumDiscount = ($afterDiscounts - $couponDiscount) * 0.05;
        }

        // ── STEP 6: Max discount cap per order (prevent negative) ─────────
        $totalDiscount = $itemDiscount + $cartDiscount + $couponDiscount + $premiumDiscount;
        $totalDiscount = min($totalDiscount, $subtotal); // cannot exceed subtotal

        $afterAllDiscounts = max(0, $subtotal - $totalDiscount);

        // ── STEP 7: Tax 5% ───────────────────────────────────────────────
        $tax = $afterAllDiscounts * 0.05;

        // ── STEP 8: Delivery ─────────────────────────────────────────────
        $delivery = $afterAllDiscounts >= 500 ? 0 : 50;

        // ── STEP 9: Final Total (never negative) ─────────────────────────
        $total = max(0, $afterAllDiscounts + $tax + $delivery);

        return [
            'items' => $items,
            'subtotal' => round($subtotal, 2),
            'item_discount' => round($itemDiscount, 2),
            'cart_discount' => round($cartDiscount, 2),
            'coupon_discount' => round($couponDiscount, 2),
            'premium_discount' => round($premiumDiscount, 2),
            'total_discount' => round($totalDiscount, 2),
            'tax' => round($tax, 2),
            'delivery' => round($delivery, 2),
            'total' => round($total, 2),
            'coupon_applied' => $couponData['code'] ?? null,
            'is_premium' => $isPremium,
        ];
    }

    private function emptyResult(): array
    {
        return [
            'items' => [],
            'subtotal' => 0,
            'item_discount' => 0,
            'cart_discount' => 0,
            'coupon_discount' => 0,
            'premium_discount' => 0,
            'total_discount' => 0,
            'tax' => 0,
            'delivery' => 0,
            'total' => 0,
            'coupon_applied' => null,
            'is_premium' => false,
        ];
    }
}
