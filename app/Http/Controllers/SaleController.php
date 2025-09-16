<?php
namespace App\Http\Controllers;

use App\Models\{Sale, SaleItem, BranchProductStock, ProductBatch, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SaleController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $q = Sale::with('branch','user');
        if(!$user->hasRole('super-admin')){
            $q->where('branch_id', optional($user->profile)->branch_id);
        }
        $sales = $q->latest()->paginate(15);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $branchId = optional(Auth::user()->profile)->branch_id;
        $stocks = BranchProductStock::with('product','batch')
            ->where('branch_id',$branchId)->where('qty','>',0)->get();
        return view('sales.create', compact('stocks'));
    }

    public function store(Request $request)
    {
        $branchId = optional(Auth::user()->profile)->branch_id;
        $data = $request->validate([
            'items'=>'required|array|min:1',
            'items.*.stock_id'=>'required|exists:branch_product_stocks,id',
            'items.*.qty'=>'required|integer|min:1',
            'items.*.unit_price'=>'required|numeric|min:0',
        ]);

        $invoice = 'INV-'.Str::upper(Str::random(6));
        $sale = Sale::create([
            'branch_id'=>$branchId,
            'user_id'=>Auth::id(),
            'invoice_no'=>$invoice,
            'total'=>0
        ]);
        $total = 0;
        foreach($data['items'] as $row){
            $stock = BranchProductStock::with('product')->findOrFail($row['stock_id']);
            $qty = min($row['qty'], $stock->qty);
            $line = $qty * $row['unit_price'];
            $total += $line;

            SaleItem::create([
                'sale_id'=>$sale->id,
                'product_id'=>$stock->product_id,
                'batch_id'=>$stock->batch_id,
                'qty'=>$qty,
                'unit_price'=>$row['unit_price'],
                'line_total'=>$line
            ]);

            $stock->qty -= $qty;
            $stock->save();
        }
        $sale->total = $total;
        $sale->save();

        return redirect()->route('sales.show',$sale)->with('ok','Sale created');
    }

    public function show(Sale $sale)
    {
        $sale->load('items.product','items.batch','branch','user');
        return view('sales.show', compact('sale'));
    }
}
