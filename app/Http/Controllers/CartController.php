<?php
namespace App\Http\Controllers;
use App\Models\Product;
use App\Services\{CartService,TrackingService};
use Illuminate\Http\Request;
class CartController extends Controller {
    public function index(CartService $cart){ return view('cart.index',['lines'=>$cart->lines(),'subtotal'=>$cart->subtotal()]); }
    public function store(Request $request,CartService $cart,TrackingService $tracking){
        $data=$request->validate(['product_id'=>'required|exists:products,id','quantity'=>'nullable|integer|min:1|max:99']);
        $product=Product::visible()->findOrFail($data['product_id']);
        $qty=$data['quantity']??1; $cart->add($product->id,$qty); $tracking->addToCart($product,$qty);
        return redirect()->route('cart.index')->with('success','Added to cart.');
    }
    public function destroy(int $product,CartService $cart){ $cart->remove($product); return back(); }
}
