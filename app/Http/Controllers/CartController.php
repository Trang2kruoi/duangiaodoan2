<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    private $cartSessionKey = 'EcomCart';

    public function index()
    {
        $cart = session()->get($this->cartSessionKey, []);
        return view('cart.index', compact('cart'));
    }

    public function add(Request $request)
    {
        $productId = $request->product_id;
        $quantity = $request->quantity ?? 1;
        $buyNow = $request->buy_now ?? false;

        $product = Product::find($productId);
        if (!$product) {
            abort(404);
        }

        $cart = session()->get($this->cartSessionKey, []);
        $found = false;

        foreach ($cart as &$item) {
            if ($item['ProductId'] == $productId) {
                $item['Quantity'] += $quantity;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $cart[] = [
                'ProductId' => $product->Id,
                'Name' => $product->Name,
                'Price' => $product->Price,
                'ImageUrl' => $product->ImageUrl,
                'Quantity' => $quantity
            ];
        }

        session()->put($this->cartSessionKey, $cart);

        if ($buyNow) {
            return redirect('/checkout');
        }

        if ($request->ajax()) {
            $cartCount = array_sum(array_column($cart, 'Quantity'));
            return response()->json(['success' => true, 'message' => 'Đã thêm vào giỏ hàng!', 'cartCount' => $cartCount]);
        }

        return redirect('/cart');
    }

    public function updateQuantity(Request $request)
    {
        $productId = $request->product_id;
        $quantity = (int) $request->quantity;

        $cart = session()->get($this->cartSessionKey, []);
        $itemTotal = 0;

        foreach ($cart as $key => &$item) {
            if ($item['ProductId'] == $productId) {
                if ($quantity <= 0) {
                    unset($cart[$key]);
                } else {
                    $item['Quantity'] = $quantity;
                    $itemTotal = $item['Price'] * $item['Quantity'];
                }
                break;
            }
        }

        $cart = array_values($cart); // re-index
        session()->put($this->cartSessionKey, $cart);

        if ($request->ajax()) {
            $cartCount = array_sum(array_column($cart, 'Quantity'));
            $totalAmount = 0;
            foreach ($cart as $i) { $totalAmount += $i['Price'] * $i['Quantity']; }

            return response()->json([
                'success' => true,
                'cartCount' => $cartCount,
                'itemTotal' => number_format($itemTotal, 0, ',', '.') . ' đ',
                'totalAmount' => number_format($totalAmount, 0, ',', '.') . ' đ'
            ]);
        }

        return redirect('/cart');
    }

    public function remove(Request $request)
    {
        $productId = $request->product_id;
        $cart = session()->get($this->cartSessionKey, []);

        foreach ($cart as $key => $item) {
            if ($item['ProductId'] == $productId) {
                unset($cart[$key]);
                break;
            }
        }

        session()->put($this->cartSessionKey, array_values($cart));
        return redirect('/cart');
    }

    public function count()
    {
        $cart = session()->get($this->cartSessionKey, []);
        $count = array_sum(array_column($cart, 'Quantity'));
        return response()->json(['count' => $count]);
    }
}
