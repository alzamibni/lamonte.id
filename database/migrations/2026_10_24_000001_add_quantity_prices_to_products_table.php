<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('price_3', 15, 2)->nullable()->after('price');
            $table->decimal('price_6', 15, 2)->nullable()->after('price_3');
            $table->decimal('price_12', 15, 2)->nullable()->after('price_6');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['price_3', 'price_6', 'price_12']);
        });
    }
};
