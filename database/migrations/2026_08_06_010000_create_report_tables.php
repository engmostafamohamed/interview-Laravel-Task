<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_reports', function (Blueprint $table): void {
            $table->id();
            $table->string('invoice')->unique();
            $table->string('purchaser');
            $table->string('distributor');
            $table->unsignedInteger('referred_distributors')->default(0);
            $table->date('order_date');
            $table->decimal('order_total', 10, 2);
            $table->string('percentage', 16);
            $table->decimal('commission', 10, 2);
            $table->timestamps();
        });

        Schema::create('transaction_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('transaction_report_id')->constrained()->cascadeOnDelete();
            $table->string('sku');
            $table->string('product_name');
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('total', 10, 2);
            $table->timestamps();
        });

        Schema::create('distributors', function (Blueprint $table): void {
            $table->id();
            $table->unsignedInteger('top_rank');
            $table->string('name');
            $table->decimal('total_sales', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('distributors');
        Schema::dropIfExists('transaction_items');
        Schema::dropIfExists('transaction_reports');
    }
};
