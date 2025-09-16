<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = ['name','code','address','phone','is_main'];
    protected $casts = ['is_main' => 'boolean'];

    public function employees(){ return $this->hasMany(EmployeeProfile::class); }
    public function stocks(){ return $this->hasMany(BranchProductStock::class); }
}
