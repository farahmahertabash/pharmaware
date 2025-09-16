<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id','product_id','batch_id','qty_requested','qty_approved','unit_price'];
    public $timestamps = false;

    public function order(){ return $this->belongsTo(Order::class); }
    public function product(){ return $this->belongsTo(Product::class); }
    public function batch(){ return $this->belongsTo(ProductBatch::class,'batch_id'); }
}
