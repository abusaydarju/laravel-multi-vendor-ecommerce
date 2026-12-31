<?php
namespace App\Http\Controllers;
use App\Models\{Order,PayoutRequest,Product,Vendor};
use Illuminate\Http\Request;
class AdminController extends Controller {
    public function dashboard(){ return view('admin.dashboard',[
        'pendingVendors'=>Vendor::where('status','pending')->count(),
        'pendingProducts'=>Product::where('status','pending')->count(),
        'orders'=>Order::count(),'pendingPayouts'=>PayoutRequest::where('status','pending')->count()]); }
    public function vendors(){ return view('admin.vendors',['vendors'=>Vendor::with('user')->latest()->get()]); }
    public function updateVendor(Request $request,Vendor $vendor){
        $data=$request->validate(['status'=>'required|in:approved,rejected,pending','commission_rate'=>'required|numeric|min:0|max:100']);
        $vendor->update($data); return back()->with('success','Vendor updated.');
    }
    public function products(){ return view('admin.products',['products'=>Product::with('vendor','category')->latest()->get()]); }
    public function updateProduct(Request $request,Product $product){
        $product->update($request->validate(['status'=>'required|in:approved,rejected,pending'])); return back()->with('success','Product updated.');
    }
    public function orders(){ return view('admin.orders',['orders'=>Order::with('subOrders.vendor')->latest()->get()]); }
    public function updateOrder(Request $request,Order $order){
        $data=$request->validate(['status'=>'required|in:pending,confirmed,delivered,cancelled']);
        $order->update($data); $order->subOrders()->update(['status'=>$data['status']]); return back()->with('success','Order updated.');
    }
    public function payouts(){ return view('admin.payouts',['payouts'=>PayoutRequest::with('vendor')->latest()->get()]); }
    public function updatePayout(Request $request,PayoutRequest $payout){
        $payout->update($request->validate(['status'=>'required|in:approved,paid,rejected,pending'])); return back()->with('success','Payout updated.');
    }
}
