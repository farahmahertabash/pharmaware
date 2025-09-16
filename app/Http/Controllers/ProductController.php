<?php
namespace App\Http\Controllers;

use App\Models\{Product, Manufacturer, BranchProductStock, ProductBatch, Branch};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('manufacturer')->latest()->paginate(15);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $manufacturers = Manufacturer::orderBy('name')->get();
        return view('products.create', compact('manufacturers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'sku'=>'required|unique:products,sku',
            'name'=>'required',
            'form'=>'nullable',
            'strength'=>'nullable',
            'unit'=>'required',
            'reorder_level'=>'nullable|integer',
            'taxable'=>'nullable|boolean',
            'manufacturer_id'=>'nullable|exists:manufacturers,id'
        ]);
        $data['taxable'] = $request->boolean('taxable');
        $product = Product::create($data);

        // Optional: initialize stock entry for current user's branch
        $branchId = optional(Auth::user()->profile)->branch_id;
        if ($branchId) {
            BranchProductStock::firstOrCreate([
                'branch_id'=>$branchId,
                'product_id'=>$product->id,
                'batch_id'=>null
            ],['qty'=>0]);
        }
        return redirect()->route('products.index')->with('ok','Product created');
    }

    public function edit(Product $product)
    {
        $manufacturers = Manufacturer::orderBy('name')->get();
        return view('products.edit', compact('product','manufacturers'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'sku'=>'required|unique:products,sku,'.$product->id,
            'name'=>'required',
            'form'=>'nullable',
            'strength'=>'nullable',
            'unit'=>'required',
            'reorder_level'=>'nullable|integer',
            'taxable'=>'nullable|boolean',
            'manufacturer_id'=>'nullable|exists:manufacturers,id'
        ]);
        $data['taxable'] = $request->boolean('taxable');
        $product->update($data);
        return redirect()->route('products.index')->with('ok','Updated');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('ok','Deleted');
    }
}
