<?php
namespace App\Services;
use App\Models\Product;
use Illuminate\Support\Collection;
class CartService {
    public function items(): array { return session('cart',[]); }
    public function add(int $productId,int $qty=1): void {
        $cart=$this->items(); $cart[$productId]=($cart[$productId]??0)+$qty; session(['cart'=>$cart]);
    }
    public function remove(int $productId): void { $cart=$this->items(); unset($cart[$productId]); session(['cart'=>$cart]); }
    public function clear(): void { session()->forget('cart'); }
    /** @return Collection<int,array{product:Product,quantity:int,line_total:int}> */
    public function lines(): Collection {
        $cart=$this->items(); if(!$cart) return collect();
        return Product::visible()->whereIn('id',array_keys($cart))->get()
            ->map(fn(Product $p)=>['product'=>$p,'quantity'=>(int)$cart[$p->id],'line_total'=>$p->price*(int)$cart[$p->id]]);
    }
    public function subtotal(): int { return (int)$this->lines()->sum('line_total'); }
    public function count(): int { return (int)array_sum($this->items()); }
}
