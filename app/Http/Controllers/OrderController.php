<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;

class OrderController extends Controller
{
    private $cartSessionKey = 'EcomCart';

    public function checkout()
    {
        $cart = session()->get($this->cartSessionKey, []);
        if (count($cart) == 0) {
            return redirect('/cart')->with('ErrorMessage', 'Giỏ hàng của bạn đang trống. Vui lòng thêm sản phẩm trước khi thanh toán.');
        }

        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['Price'] * $item['Quantity'];
        }

        return view('orders.checkout', compact('cart', 'totalAmount'));
    }

    public function processCheckout(Request $request)
    {
        $cart = session()->get($this->cartSessionKey, []);
        if (count($cart) == 0) {
            return redirect('/cart')->with('ErrorMessage', 'Giỏ hàng của bạn đang trống!');
        }

        $request->validate([
            'FullName' => 'required|max:100',
            'Email' => 'required|email|max:100',
            'PhoneNumber' => 'required|max:20',
            'ShippingAddress' => 'required|max:500',
            'PaymentMethod' => 'required|max:50'
        ], [
            'FullName.required' => 'Họ tên người nhận là bắt buộc',
            'Email.required' => 'Email là bắt buộc',
            'Email.email' => 'Địa chỉ email không hợp lệ',
            'PhoneNumber.required' => 'Số điện thoại là bắt buộc',
            'ShippingAddress.required' => 'Địa chỉ nhận hàng là bắt buộc'
        ]);

        if ($request->PaymentMethod == 'Online') {
            return $this->finalizeOrder($request->all(), $cart, true);
        }

        return $this->finalizeOrder($request->all(), $cart, false);
    }

    public function payment($id)
    {
        $order = Order::findOrFail($id);
        if ($order->PaymentMethod !== 'Online' || $order->PaymentStatus === 'Paid') {
            return redirect('/checkout/success/' . $id);
        }

        return view('orders.payment', compact('order'));
    }

    public function checkPaymentStatus($id)
    {
        $order = Order::findOrFail($id);
        return response()->json(['status' => $order->PaymentStatus]);
    }

    private function finalizeOrder($data, $cart, $isOnline = false)
    {
        $totalAmount = 0;
        foreach ($cart as $item) {
            $totalAmount += $item['Price'] * $item['Quantity'];
        }

        $finalNotes = $data['OrderNotes'] ?? '';
        if (!empty($data['CompanyName'])) $finalNotes .= "\nCông ty: " . $data['CompanyName'];
        if (!empty($data['CompanyScale'])) $finalNotes .= "\nQuy mô: " . $data['CompanyScale'];
        if (!empty($data['ServiceNeeds']) && is_array($data['ServiceNeeds'])) {
            $finalNotes .= "\nDịch vụ thêm: " . implode(', ', $data['ServiceNeeds']);
        }

        // Create Order
        $order = Order::create([
            'FullName' => $data['FullName'],
            'Email' => $data['Email'],
            'PhoneNumber' => $data['PhoneNumber'],
            'ShippingAddress' => $data['ShippingAddress'],
            'OrderNotes' => trim($finalNotes),
            'OrderDate' => now(),
            'TotalAmount' => $totalAmount,
            'PaymentMethod' => $data['PaymentMethod'],
            'PaymentStatus' => 'Pending'
        ]);

        // Add details & deduct stock
        foreach ($cart as $item) {
            $product = Product::find($item['ProductId']);
            if ($product) {
                if ($product->Stock < $item['Quantity']) {
                    return redirect('/cart')->with('ErrorMessage', "Sản phẩm {$product->Name} chỉ còn {$product->Stock} sản phẩm trong kho.");
                }

                $product->Stock -= $item['Quantity'];
                $product->save();

                OrderDetail::create([
                    'OrderId' => $order->Id,
                    'ProductId' => $item['ProductId'],
                    'Quantity' => $item['Quantity'],
                    'UnitPrice' => $item['Price']
                ]);
            }
        }

        // Clear cart
        session()->forget($this->cartSessionKey);

        if ($isOnline) {
            return redirect('/checkout/payment/' . $order->Id);
        }
        return redirect('/checkout/success/' . $order->Id);
    }

    public function success($id)
    {
        $order = Order::with('orderDetails.product')->find($id);

        if (!$order) {
            abort(404);
        }

        return view('orders.success', compact('order'));
    }
}
