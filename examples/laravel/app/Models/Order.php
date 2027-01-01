<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'number', 'status', 'total', 'quantity', 'is_paid', 'ordered_on', 'paid_at', 'note'];

    protected $casts = ['ordered_on' => 'date', 'paid_at' => 'datetime', 'is_paid' => 'boolean'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function nextNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';
        $last = static::withTrashed()->where('number', 'like', $prefix.'%')->lockForUpdate()->max('number');

        return $prefix.str_pad((int) substr((string) $last, -4) + 1, 4, '0', STR_PAD_LEFT); // INV-20270131-0001
    }
}
