<?php
namespace App\Http\Controllers;
use App\Models\{Category,Product};
use Illuminate\Http\Request;
use Illuminate\Support\Str;
class VendorController extends Controller {
    private function vendor(Request $request){ return $request->user()->vendor; }
    public function dashboard(Request $request){
        $vendor=$this->vendor($request);
        return view('vendor.dashboard',['vendor'=>$vendor,'balance'=>$vendor->availableBalance(),
            'subOrders'=>$vendor->subOrders()->with('order')->latest()->take(10)->get()]);
    }
    public function products(Request $request){ return view('vendor.products',['products'=>$this->vendor($request)->products()->with('category')->latest()->get(),'categories'=>Category::all(),'vendor'=>$this->vendor($request)]); }
    public function storeProduct(Request $request){
        $vendor=$this->vendor($request); abort_unless($vendor->isApproved(),403,'Shop is pending approval.');
        $data=$request->validate(['category_id'=>'required|exists:categories,id','name'=>'required|string|max:150','description'=>'nullable|string','price'=>'required|integer|min:1','stock'=>'required|integer|min:0']);
        $vendor->products()->create($data+['slug'=>Str::slug($data['name']).'-'.Str::lower(Str::random(6)),'status'=>'pending']);
        return back()->with('success','Product submitted for admin approval.');
    }
    public function payouts(Request $request){ $v=$this->vendor($request); return view('vendor.payouts',['vendor'=>$v,'balance'=>$v->availableBalance(),'payouts'=>$v->payoutRequests()->latest()->get()]); }
    public function storePayout(Request $request){
        $vendor=$this->vendor($request); abort_unless($vendor->isApproved(),403);
        $data=$request->validate(['amount'=>'required|integer|min:'.config('shop.payout_minimum'),'method'=>'required|in:bkash,bank','account_number'=>'required|string|max:50']);
        if($data['amount']>$vendor->availableBalance()) return back()->withErrors(['amount'=>'Amount exceeds available balance.']);
        $vendor->payoutRequests()->create($data);
        return back()->with('success','Payout requested.');
    }
}
