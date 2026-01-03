<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_tracking', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->nullable();
            $table->string('tracking_id', 100);
            $table->string('contact', 20)->nullable();
            $table->string('customer_name', 150)->nullable();
            $table->string('product_name')->nullable();
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->decimal('advance_amount', 10, 2)->default(0);
            $table->decimal('remaining_amount', 10, 2)->default(0);
            $table->text('transport_detail')->nullable();
            $table->string('shipping_included', 250)->nullable();
            $table->string('from_location')->nullable();
            $table->string('to_location')->nullable();
            $table->date('dispatch_date')->nullable();
            $table->enum('status', ['Shipping', 'OnTheWay', 'Near By City', 'Deliver', 'Order Placed'])->default('Shipping');
            $table->date('expected_delivery')->nullable();
            $table->timestamps();

            $table->index('tracking_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_tracking');
    }
};
