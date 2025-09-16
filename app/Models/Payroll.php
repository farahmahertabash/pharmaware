<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    protected $fillable = ['user_id','branch_id','month','gross','net','details'];
    protected $casts = ['gross'=>'decimal:2','net'=>'decimal:2','details'=>'array'];

    public function user(){ return $this->belongsTo(User::class); }
    public function branch(){ return $this->belongsTo(Branch::class); }
}
