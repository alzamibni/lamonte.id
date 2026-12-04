<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sku');
            $table->string('product_name');
            $table->unsignedInteger('previous_stock');
            $table->unsignedInteger('new_stock');
            $table->integer('change');
            $table->string('note')->nullable();
            $table->timestamps();
            $table->index('created_at');
        });

        $now = now();
        DB::table('products')->orderBy('id')->get()->each(function ($product) use ($now) {
            $stock = (int) $product->stock;

            DB::table('stock_movements')->insert([
                'product_id' => $product->id,
                'sku' => $product->sku,
                'product_name' => $product->name,
                'previous_stock' => 0,
                'new_stock' => $stock,
                'change' => $stock,
                'note' => 'Saldo awal saat riwayat stok diaktifkan',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
