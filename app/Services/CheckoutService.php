<?php
namespace App\Services;
use App\Models\{Order,Product,User};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class CheckoutService {
    public function __construct(private TrackingService $tracking) {}
    /**
     * Create a COD order, split it into per-vendor sub-orders and calculate
     * commission per vendor. All amounts are integer BDT.
     * @param array<int,int> $cart product_id => quantity
     */
    public function placeOrder(array $customer,array $cart,?User $user=null): Order {
        if(!$cart) throw ValidationException::withMessages(['cart'=>'Your cart is empty.']);
        $zone=$customer['delivery_zone'];
        $delivery=(int)config("shop.delivery_charges.$zone");
        return DB::transaction(function() use ($customer,$cart,$user,$zone,$delivery){
            $products=Product::visible()->with('vendor')->whereIn('id',array_keys($cart))->lockForUpdate()->get();
            if($products->count()!==count($cart)) throw ValidationException::withMessages(['cart'=>'Some products are no longer available.']);
            foreach($products as $p){
                if($p->stock < (int)$cart[$p->id]) throw ValidationException::withMessages(['cart'=>"Not enough stock for {$p->name}."]);
            }
            $subtotal=$products->sum(fn($p)=>$p->price*(int)$cart[$p->id]);
            $order=Order::create([
                'user_id'=>$user?->id,'customer_name'=>$customer['customer_name'],
                'customer_phone'=>$customer['customer_phone'],'customer_address'=>$customer['customer_address'],
                'delivery_zone'=>$zone,'delivery_charge'=>$delivery,'subtotal'=>$subtotal,
                'total'=>$subtotal+$delivery,'payment_method'=>'cod','status'=>'pending',
            ]);
            foreach($products->groupBy('vendor_id') as $vendorId=>$vendorProducts){
                $vendor=$vendorProducts->first()->vendor;
                $vendorSubtotal=$vendorProducts->sum(fn($p)=>$p->price*(int)$cart[$p->id]);
                $commission=(int)round($vendorSubtotal*(float)$vendor->commission_rate/100);
                $subOrder=$order->subOrders()->create([
                    'vendor_id'=>$vendorId,'subtotal'=>$vendorSubtotal,
                    'commission_rate'=>$vendor->commission_rate,'commission_amount'=>$commission,
                    'vendor_earning'=>$vendorSubtotal-$commission,'status'=>'pending',
                ]);
                foreach($vendorProducts as $p){
                    $qty=(int)$cart[$p->id];
                    $order->items()->create([
                        'sub_order_id'=>$subOrder->id,'product_id'=>$p->id,'vendor_id'=>$vendorId,
                        'product_name'=>$p->name,'unit_price'=>$p->price,'quantity'=>$qty,
                        'line_total'=>$p->price*$qty,
                    ]);
                    $p->decrement('stock',$qty);
                }
            }
            $this->tracking->purchase($order);
            return $order->load('subOrders.vendor','items');
        });
    }
}
