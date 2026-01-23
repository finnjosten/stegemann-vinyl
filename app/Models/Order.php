<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\Product;
use App\Models\OrderStatus;

class Order extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'user_id',
        'status_id',
        'price',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'float',
    ];

    public function products() {
        return $this->belongsToMany(Product::class, 'order_product')->withPivot('product_quantity');
    }

    public function status() {
        return $this->belongsTo(OrderStatus::class, 'status_id');
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
