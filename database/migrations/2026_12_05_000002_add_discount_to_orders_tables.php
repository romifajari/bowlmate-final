<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('subtotal')->default(0)->after('status');
            $table->unsignedInteger('discount')->default(0)->after('subtotal');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedInteger('discount')->default(0)->after('price');
        });

        DB::table('orders')->update(['subtotal' => DB::raw('total')]);
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn('discount');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'discount']);
        });
    }
};
