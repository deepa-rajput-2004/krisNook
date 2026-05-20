<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('order_number')->unique();

            // contact
            $table->string('email');

            // shipping
            $table->string('first_name');
            $table->string('last_name');
            $table->text('address');
            $table->string('apartment')->nullable();
            $table->string('city');
            $table->string('state');
            $table->string('pincode');
            $table->string('phone');

            // payment
            $table->string('payment_method')->default('cod');

            // price
            $table->decimal('subtotal',10,2);
            $table->decimal('shipping',10,2)->default(0);
            $table->decimal('total',10,2);

            // order status
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};