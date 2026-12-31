<?php
namespace App\Http\Controllers;
use App\Services\{CartService,CheckoutService,TrackingService};
use Illuminate\Http\Request;
class CheckoutController extends Controller {
    public function create(CartService $cart,TrackingService $tracking){
        if($cart->count()===0) return redirect()->route('home')->with('error','Your cart is empty.');
        $tracking->initiateCheckout($cart->subtotal());
        return view('checkout.create',['lines'=>$cart->lines(),'subtotal'=>$cart->subtotal(),'charges'=>config('shop.delivery_charges')]);
    }
    public function store(Request $request,CartService $cart,CheckoutService $checkout){
        $data=$request->validate([
            'customer_name'=>'required|string|max:100','customer_phone'=>'required|string|max:20',
            'customer_address'=>'required|string|max:255','delivery_zone'=>'required|in:dhaka,outside_dhaka',
        ]);
        $order=$checkout->placeOrder($data,$cart->items(),$request->user());
        $cart->clear();
        return redirect()->route('checkout.success',$order);
    }
    public function success(\App\Models\Order $order){ return view('checkout.success',['order'=>$order->load('subOrders.vendor','items')]); }
}
