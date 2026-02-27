<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property int $product_id
 * @property int $order_item_id
 * @property int $rating
 * @property string|null $review
 * @property bool $approved
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property-read \App\Models\User $user
 * @property-read \App\Models\Product $product
 * @property-read \App\Models\OrderItem $orderItem
 */
class Review extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'product_id', 'order_item_id', 'rating', 'review', 'approved'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    /**
     * Get average rating for a product
     */
    public static function getAverageRating($productId)
    {
        return self::where('product_id', $productId)->avg('rating') ?? 0;
    }

    /**
     * Get total review count for a product
     */
    public static function getReviewCount($productId)
    {
        return self::where('product_id', $productId)->count();
    }
}
