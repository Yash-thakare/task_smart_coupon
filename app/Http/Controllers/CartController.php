<?php

namespace App\Http\Controllers;

use App\Services\CartService;

use Illuminate\Http\Request;

class CartController extends Controller
{

    public function __construct(protected CartService $cart) {}


    public function index()
    {
        $isPremium = session('is_premium', false);
        $summary   = $this->cart->calculate($isPremium);
        return view('cart.index', ['summary' => $summary]);
    }


    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer|exists:products,id',
            'qty'        => 'required|integer|min:1',
        ]);

        $result = $this->cart->addItem(
            $request->integer('product_id'),
            $request->integer('qty')
        );

        return response()->json(array_merge($result, [
            'cart_count' => count($this->cart->getCart()),
        ]));
    }


    public function remove(Request $request)
    {
        $this->cart->removeItem($request->integer('product_id'));
        return response()->json(['success' => true]);
    }


    public function applyCoupon(Request $request)
    {
        $request->validate(['code' => 'required|string|max:20']);
        $result  = $this->cart->applyCoupon($request->code);
        $isPremium = session('is_premium', false);
        $summary = $this->cart->calculate($isPremium);
        return response()->json(array_merge($result, ['summary' => $summary]));
    }


    public function removeCoupon()
    {
        $this->cart->removeCoupon();
        return redirect()->route('cart.index');
    }


    public function togglePremium()
    {
        session(['is_premium' => !session('is_premium', false)]);
        return redirect()->route('cart.index');
    }


    public function clear()
    {
        $this->cart->clearCart();
        return redirect()->route('products.index');
    }
}
