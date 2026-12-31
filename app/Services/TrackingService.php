<?php
namespace App\Services;
/**
 * Data-layer style tracking hooks (Meta Pixel / CAPI / GA4 ready).
 * Events are pushed to the session and rendered as window.dataLayer in the
 * layout. Real pixel/GTM/GA4 IDs come from .env; defaults are placeholders.
 * Server-side CAPI would consume the same event payloads in production.
 */
class TrackingService {
    public function push(string $event,array $params=[]): void {
        $events=session('data_layer',[]);
        $events[]=['event'=>$event]+$params;
        session(['data_layer'=>$events]);
    }
    public function viewContent($product): void { $this->push('ViewContent',['content_ids'=>[$product->id],'content_name'=>$product->name,'value'=>$product->price,'currency'=>'BDT']); }
    public function addToCart($product,int $qty): void { $this->push('AddToCart',['content_ids'=>[$product->id],'value'=>$product->price*$qty,'currency'=>'BDT']); }
    public function initiateCheckout(int $value): void { $this->push('InitiateCheckout',['value'=>$value,'currency'=>'BDT']); }
    public function purchase($order): void { $this->push('Purchase',['transaction_id'=>$order->id,'value'=>$order->total,'currency'=>'BDT']); }
}
