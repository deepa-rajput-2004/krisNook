<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('reviews', 'order_id')) {
            Schema::table('reviews', function (Blueprint $table) {
                $table->foreignId('order_id')->nullable()->after('product_id')->constrained()->cascadeOnDelete();
            });
        }

        try {
            Schema::table('reviews', function (Blueprint $table) {
                $table->dropUnique(['user_id', 'product_id']);
            });
        } catch (\Exception $e) {
            // Index might not exist or already dropped
        }

        try {
            Schema::table('reviews', function (Blueprint $table) {
                $table->unique(['user_id', 'product_id', 'order_id']);
            });
        } catch (\Exception $e) {
            // Index might already exist
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'product_id', 'order_id']);
            $table->dropConstrainedForeignId('order_id');
            $table->unique(['user_id', 'product_id']);
        });
    }
};
