<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\FlashSale
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $banner_image
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $end_date
 * @property bool $is_active
 * @property int|null $max_quantity_per_user
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\FlashSaleProduct[] $products
 * @property-read int|null $products_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\FlashSaleOrder[] $orders
 * @property-read int|null $orders_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale query()
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereBannerImage($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereMaxQuantityPerUser($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale active()
 * @method static \Illuminate\Database\Eloquent\Builder|FlashSale current()
 * @method static \Database\Factories\FlashSaleFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class FlashSale extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'banner_image',
        'start_date',
        'end_date',
        'is_active',
        'max_quantity_per_user',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'max_quantity_per_user' => 'integer',
    ];

    /**
     * Get the products for the flash sale.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function products(): HasMany
    {
        return $this->hasMany(FlashSaleProduct::class);
    }

    /**
     * Get the orders for the flash sale.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function orders(): HasMany
    {
        return $this->hasMany(FlashSaleOrder::class);
    }

    /**
     * Scope a query to only include active flash sales.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include current flash sales.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCurrent($query)
    {
        $now = now();
        return $query->where('start_date', '<=', $now)
                    ->where('end_date', '>=', $now)
                    ->where('is_active', true);
    }

    /**
     * Check if the flash sale is currently active.
     *
     * @return bool
     */
    public function isCurrentlyActive(): bool
    {
        $now = now();
        return $this->is_active && 
               $this->start_date <= $now && 
               $this->end_date >= $now;
    }
}