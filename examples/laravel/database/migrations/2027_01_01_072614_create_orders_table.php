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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('number', 20)->unique();
            $table->string('status')->default('pending')->index();
            $table->decimal('total', 12, 2);
            $table->unsignedInteger('quantity');
            $table->boolean('is_paid')->default(false);
            $table->date('ordered_on');
            $table->dateTime('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->json('address')->nullable();
            $table->timestamps(); // created_at dan updated_at
            $table->softDeletes(); // deleted_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
