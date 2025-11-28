<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // allow mass assignment
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    protected $appends = [];

    protected $hidden = [];

    // allow image mass assignment including new image field
    protected $fillable = ['name','sku','description','price','stock','category','image'];

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function adjustStock(int $quantity, string $type)
    {
        if ($type === 'in') {
            $this->increment('stock', $quantity);
        } else {
            $this->decrement('stock', $quantity);
            if ($this->stock < 0) {
                $this->stock = 0;
                $this->save();
            }
        }
    }
}
