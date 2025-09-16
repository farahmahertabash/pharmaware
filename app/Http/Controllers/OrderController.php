<?php
namespace App\Http\Controllers;

use App\Models\{Order, OrderItem, Product, ProductBatch, Branch, BranchProductStock};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $q = Order::with('branch');
        if(!$user->hasRole('super-admin')){
            $q->where('branch_id', optional($user->profile)->branch_id);
        }
        $orders = $q->latest()->paginate(15);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        // Branch managers create orders
        $products = Product::orderBy('name')->get();
        $batches = ProductBatch::orderByDesc('expiry_date')->get();
        return view('orders.create', compact('products','batches'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $branchId = optional($user->profile)->branch_id;
        $data = $request->validate([
            'items'=>'required|array|min:1',
            'items.*.product_id'=>'required|exists:products,id',
            'items.*.batch_id'=>'nullable|exists:product_batches,id',
            'items.*.qty_requested'=>'required|integer|min:1',
        ]);

        $order = Order::create([
            'branch_id'=>$branchId,
            'requested_by'=>$user->id,
            'status'=>'pending',
            'notes'=>$request->input('notes')
        ]);

        foreach($data['items'] as $row){
            OrderItem::create([
                'order_id'=>$order->id,
                'product_id'=>$row['product_id'],
                'batch_id'=>$row['batch_id'] ?? null,
                'qty_requested'=>$row['qty_requested'],
                'qty_approved'=>0,
                'unit_price'=>0
            ]);
        }
        return redirect()->route('orders.index')->with('ok','Order placed');
    }

    public function edit(Order $order)
    {
        $order->load('items.product','items.batch','branch');
        return view('orders.edit', compact('order'));
    }

    public function update(Request $request, Order $order)
    {
        // Super admin approves & fulfills
        $this->authorize('update', $order); // optional policy if added
        $validated = $request->validate([
            'status'=>'required|in:pending,approved,rejected,fulfilled',
            'items'=>'nullable|array',
            'items.*.id'=>'required|exists:order_items,id',
            'items.*.qty_approved'=>'required|integer|min:0',
        ]);

        if(isset($validated['items'])){
            foreach($validated['items'] as $row){
                $oi = $order->items()->where('id',$row['id'])->first();
                if($oi){
                    $oi->qty_approved = $row['qty_approved'];
                    $oi->save();
                }
            }
        }

        if($validated['status']==='fulfilled'){
            // move stock to branch
            foreach($order->items as $oi){
                if($oi->qty_approved > 0){
                    BranchProductStock::firstOrCreate([
                        'branch_id'=>$order->branch_id,
                        'product_id'=>$oi->product_id,
                        'batch_id'=>$oi->batch_id
                    ],['qty'=>0]);
                    $bps = BranchProductStock::where([
                        'branch_id'=>$order->branch_id,
                        'product_id'=>$oi->product_id,
                        'batch_id'=>$oi->batch_id
                    ])->first();
                    $bps->qty += $oi->qty_approved;
                    $bps->save();
                }
            }
        }

        $order->status = $validated['status'];
        $order->save();

        return back()->with('ok','Order updated');
    }
}
