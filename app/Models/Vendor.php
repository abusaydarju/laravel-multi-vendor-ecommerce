<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo,HasMany};
class Vendor extends Model {
    protected $guarded=[];
    protected function casts(): array { return ['commission_rate'=>'decimal:2']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function products(): HasMany { return $this->hasMany(Product::class); }
    public function subOrders(): HasMany { return $this->hasMany(SubOrder::class); }
    public function payoutRequests(): HasMany { return $this->hasMany(PayoutRequest::class); }
    public function isApproved(): bool { return $this->status==='approved'; }
    /** Earnings from delivered sub-orders minus paid/pending payouts. */
    public function availableBalance(): int {
        $earned=(int)$this->subOrders()->whereHas('order',fn($q)=>$q->where('status','delivered'))->sum('vendor_earning');
        $reserved=(int)$this->payoutRequests()->whereIn('status',['pending','approved','paid'])->sum('amount');
        return max(0,$earned-$reserved);
    }
}
