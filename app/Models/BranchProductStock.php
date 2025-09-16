<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BranchProductStock extends Model
{
    protected $fillable = ['branch_id','product_id','batch_id','qty'];
    public $timestamps = false;

    public function branch(){ return $this->belongsTo(Branch::class); }
    public function product(){ return $this->belongsTo(Product::class); }
    public function batch(){ return $this->belongsTo(ProductBatch::class,'batch_id'); }
}
