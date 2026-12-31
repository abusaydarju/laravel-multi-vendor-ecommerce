<?php
namespace App\Http\Controllers;
use App\Models\{Category,Product};
use App\Services\TrackingService;
use Illuminate\Http\Request;
class CatalogController extends Controller {
    public function index(Request $request){
        $products=Product::visible()->with('vendor','category')
            ->when($request->filled('q'),fn($q)=>$q->where('name','like','%'.$request->q.'%'))
            ->when($request->filled('category'),fn($q)=>$q->whereHas('category',fn($c)=>$c->where('slug',$request->category)))
            ->latest()->paginate(12)->withQueryString();
        return view('catalog.index',['products'=>$products,'categories'=>Category::all()]);
    }
    public function show(Product $product,TrackingService $tracking){
        abort_unless($product->status==='approved' && $product->is_active && $product->vendor->isApproved(),404);
        $tracking->viewContent($product);
        return view('catalog.show',['product'=>$product->load('vendor','category')]);
    }
}
