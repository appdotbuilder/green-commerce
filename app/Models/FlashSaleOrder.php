<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\FlashSaleOrder
 *
 * @property int $id
 * @property int $flash_sale_id
 * @property int $user_id
 * @property int $product_id
 * @property int $quantity
 * @property float $unit_price
 * @property float $total_price
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\FlashSale $flashSale
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Product $product
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder query()
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder whereFlashSaleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder whereQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder whereTotalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder whereUnitPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleOrder whereUserId($value)

 * 
 * @mixin \Eloquent
 */
class FlashSaleOrder extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'flash_sale_id',
        'user_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the flash sale that owns the order.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function flashSale(): BelongsTo
    {
        return $this->belongsTo(FlashSale::class);
    }

    /**
     * Get the user that owns the order.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the product that owns the order.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}