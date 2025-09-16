<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Manufacturer, Product, ProductBatch, Branch, BranchProductStock};

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $man = Manufacturer::firstOrCreate(['name'=>'HealthCorp'],['email'=>'info@healthcorp.test']);
        $prod1 = Product::firstOrCreate(['sku'=>'PCM500'],[
            'name'=>'Paracetamol', 'form'=>'Tablet','strength'=>'500mg','unit'=>'box','reorder_level'=>5,'taxable'=>false,'manufacturer_id'=>$man->id
        ]);
        $prod2 = Product::firstOrCreate(['sku'=>'AMOX500'],[
            'name'=>'Amoxicillin','form'=>'Capsule','strength'=>'500mg','unit'=>'box','reorder_level'=>5,'taxable'=>false,'manufacturer_id'=>$man->id
        ]);

        $batch1 = ProductBatch::firstOrCreate(['product_id'=>$prod1->id,'lot_number'=>'P500-A'],[
            'expiry_date'=>now()->addMonths(12)->toDateString(),'cost_price'=>2.50
        ]);
        $batch2 = ProductBatch::firstOrCreate(['product_id'=>$prod2->id,'lot_number'=>'A500-B'],[
            'expiry_date'=>now()->addMonths(10)->toDateString(),'cost_price'=>3.10
        ]);

        $rafah = Branch::where('code','RAF')->first();
        $kh = Branch::where('code','KHY')->first();

        foreach ([$rafah,$kh] as $branch) {
            if(!$branch) continue;
            BranchProductStock::firstOrCreate([
                'branch_id'=>$branch->id,'product_id'=>$prod1->id,'batch_id'=>$batch1->id
            ],['qty'=>20]);
            BranchProductStock::firstOrCreate([
                'branch_id'=>$branch->id,'product_id'=>$prod2->id,'batch_id'=>$batch2->id
            ],['qty'=>15]);
        }
    }
}
