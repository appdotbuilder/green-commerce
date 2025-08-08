<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\FlashSaleProduct
 *
 * @property int $id
 * @property int $flash_sale_id
 * @property int $product_id
 * @property float $original_price
 * @property float $flash_price
 * @property float $discount_percentage
 * @property int|null $max_quantity
 * @property int $sold_quantity
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\FlashSale $flashSale
 * @property-read \App\Models\Product $product
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct query()
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereDiscountPercentage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereFlashPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereFlashSaleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereMaxQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereOriginalPrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereProductId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereSoldQuantity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSaleProduct whereUpdatedAt($value)

 * 
 * @mixin \Eloquent
 */
class FlashSaleProduct extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'flash_sale_id',
        'product_id',
        'original_price',
        'flash_price',
        'discount_percentage',
        'max_quantity',
        'sold_quantity',
        'is_active',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'original_price' => 'decimal:2',
        'flash_price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'max_quantity' => 'integer',
        'sold_quantity' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Get the flash sale that owns the product.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function flashSale(): BelongsTo
    {
        return $this->belongsTo(FlashSale::class);
    }

    /**
     * Get the product that owns the flash sale product.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Check if there are available quantities.
     *
     * @return bool
     */
    public function hasAvailableQuantity(): bool
    {
        if ($this->max_quantity === null) {
            return true;
        }

        return $this->sold_quantity < $this->max_quantity;
    }

    /**
     * Get remaining quantity.
     *
     * @return int|null
     */
    public function getRemainingQuantity(): ?int
    {
        if ($this->max_quantity === null) {
            return null;
        }

        return max(0, $this->max_quantity - $this->sold_quantity);
    }
}