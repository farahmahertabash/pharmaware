<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Product, BranchProductStock, Order, Sale};
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = Auth::user();
        $queryBranchId = optional($user->profile)->branch_id;

        $totalProducts = Product::count();
        $totalOrders = Order::when($queryBranchId && !$user->hasRole('super-admin'), function($q) use ($queryBranchId){
            $q->where('branch_id',$queryBranchId);
        })->count();

        $totalSales = Sale::when($queryBranchId && !$user->hasRole('super-admin'), function($q) use ($queryBranchId){
            $q->where('branch_id',$queryBranchId);
        })->sum('total');

        $lowStock = BranchProductStock::when($queryBranchId && !$user->hasRole('super-admin'), function($q) use ($queryBranchId){
            $q->where('branch_id',$queryBranchId);
        })->where('qty','<',5)->with('product')->take(10)->get();

        return view('dashboard', compact('totalProducts','totalOrders','totalSales','lowStock'));
    }
}
