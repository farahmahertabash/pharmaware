<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'sku','name','form','strength','unit','reorder_level','taxable','manufacturer_id'
    ];
    protected $casts = ['taxable'=>'boolean'];

    public function manufacturer(){ return $this->belongsTo(Manufacturer::class); }
    public function batches(){ return $this->hasMany(ProductBatch::class); }
}
