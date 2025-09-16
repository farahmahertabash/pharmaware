<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['branch_id','requested_by','status','notes'];

    public function items(){ return $this->hasMany(OrderItem::class); }
    public function branch(){ return $this->belongsTo(Branch::class); }
    public function requester(){ return $this->belongsTo(User::class,'requested_by'); }
}
