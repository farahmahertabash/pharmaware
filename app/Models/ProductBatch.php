<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ProductBatch extends Model
{
    protected $fillable = ['product_id','lot_number','expiry_date','cost_price','note'];
    protected $casts = ['expiry_date'=>'date','cost_price'=>'decimal:2'];

    public function product(){ return $this->belongsTo(Product::class); }
}
