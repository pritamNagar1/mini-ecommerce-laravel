<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Stripe\Stripe;
use Stripe\Checkout\Session;
use App\Models\Order;

class CheckoutController extends Controller
{
    public function checkout()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $cart = session('cart');

        $lineItems = [];

        foreach($cart as $item){
            $lineItems[] = [
                'price_data' => [
                    'currency' => 'inr',
                    'product_data' => [
                        'name' => $item['name'],
                    ],
                    'unit_amount' => $item['price'] * 100,
                ],
                'quantity' => $item['quantity'],
            ];
        }

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => $lineItems,
            'mode' => 'payment',
            'success_url' => url('/success'),
            'cancel_url' => url('/cart'),
        ]);

        return redirect($session->url);
    }

    public function success(Request $request)
    {
        $cart = session('cart');

        $total = 0;
        foreach($cart as $item){
            $total += $item['price'] * $item['quantity'];
        }

        Order::create([
            'total_amount' => $total,
            'stripe_id' => 'stripe_session',
            'status' => 'paid'
        ]);

        session()->forget('cart');

        return view('success');
    }
}
