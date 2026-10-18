<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_ins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('outlet_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->date('received_date');
            $table->string('note')->nullable();
            $table->unsignedInteger('total_quantity')->default(0);
            $table->timestamps();

            $table->index(['outlet_id', 'received_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_ins');
    }
};
