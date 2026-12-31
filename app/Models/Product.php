<?php
namespace App\Models;
use Illuminate\Database\Eloquent\{Builder,Model};
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Product extends Model { protected $guarded=[];
    protected function casts(): array { return ['is_active'=>'boolean','price'=>'integer','stock'=>'integer']; }
    public function vendor(): BelongsTo { return $this->belongsTo(Vendor::class); }
    public function category(): BelongsTo { return $this->belongsTo(Category::class); }
    public function scopeVisible(Builder $q): Builder {
        return $q->where('status','approved')->where('is_active',true)
                 ->whereHas('vendor',fn($v)=>$v->where('status','approved'));
    }
}
