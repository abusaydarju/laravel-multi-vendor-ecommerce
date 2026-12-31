<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo,HasMany};
class Order extends Model { protected $guarded=[];
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function subOrders(): HasMany { return $this->hasMany(SubOrder::class); }
    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
}
