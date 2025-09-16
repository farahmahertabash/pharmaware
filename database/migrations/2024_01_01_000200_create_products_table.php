<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->unique();
            $table->string('name');
            $table->string('form')->nullable();
            $table->string('strength')->nullable();
            $table->string('unit')->default('pcs');
            $table->unsignedInteger('reorder_level')->default(0);
            $table->boolean('taxable')->default(false);
            $table->foreignId('manufacturer_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('products');
    }
};
