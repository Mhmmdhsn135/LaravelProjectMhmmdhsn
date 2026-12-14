<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $fillable = ['user_id', 'session_id', 'product_id', 'quantity'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function current()
    {
        $query = static::query();

        if (auth()->check()) {
            return $query->where('user_id', auth()->id());
        }

        return $query->where('session_id', session()->getId());
    }

    public static function count(): int
    {
        return (int) static::current()->sum('quantity');
    }

    public static function total(): int
    {
        return (int) static::current()
            ->join('products', 'carts.product_id', '=', 'products.id')
            ->sum(\DB::raw('carts.quantity * products.price'));
    }
}
