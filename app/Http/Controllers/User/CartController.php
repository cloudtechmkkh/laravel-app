<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Auth;
use App\Models\Stock;
use App\Constants\Common;

class CartController extends Controller
{
    public function index()
    {
        $user = User::findOrFail(Auth::id());
        $products = $user->products;
        $totalPrice = 0;

        foreach($products as $product){
        $totalPrice += $product->price * $product->pivot->quantity;
        }

        return view('user.cart', compact('products', 'totalPrice'));
    }

    public function add(Request $request)
    {
        $itemInCart = Cart::where('product_id', $request->product_id)
        ->where('user_id', Auth::id())
        ->first();

        if($itemInCart){
            $itemInCart->quantity += $request->quantity;
            $itemInCart->save();
        } else {
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity,
            ]);
        }

        return redirect()->route('cart.index');
    }

    public function delete($id)
    {
        Cart::where('product_id', $id)
        ->where('user_id', Auth::id())
        ->delete();

        return redirect()->route('cart.index');
    }

    public function checkout()
    {
            $user = User::findOrFail(Auth::id());
            $products = $user->products;

            $lineItems = [];
            foreach($products as $product){
                $quantity = '';
                $quantity = Stock::where('product_id', $product->id)->sum('quantity');

                if($product->pivot->quantity > $quantity){
                    return redirect()->route('cart.index');
                } else {
                    $lineItem = [
                        'price_data' => [
                            'currency' => 'jpy',
                            'unit_amount' => $product->price,
                            'product_data' => [
                                'name' => $product->name,
                                'description' => $product->information,
                            ],
                        ],
                        'quantity' => $product->pivot->quantity,
                    ];
                    array_push($lineItems, $lineItem);
                }
            }

            foreach($products as $product){
                Stock::create([
                    'product_id' => $product->id,
                    'type' => Common::PRODUCT_LIST['reduce'],
                    'quantity' => $product->pivot->quantity * -1,
                ]);
            }

            \Stripe\Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

            $checkout_session = \Stripe\Checkout\Session::create([
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('cart.success'),
                'cancel_url' => route('cart.cancel'),
            ]);

            return redirect()->away($checkout_session->url);
    }

    public function success()
    {
        Cart::where('user_id', Auth::id())->delete();
        return redirect()->route('items.index');
    }

    public function cancel()
    {
        $user = User::findOrFail(Auth::id());

        foreach($user->products as $product){
            Stock::create([
                'product_id' => $product->id,
                'type' => Common::PRODUCT_LIST['add'],
                'quantity' => $product->pivot->quantity,
            ]);
        }

        return redirect()->route('cart.index');
    }
}
