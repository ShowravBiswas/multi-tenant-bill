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
        Schema::create('bills', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('flat_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('owner_id'); // denormalized, ease tenant isolation
            $table->date('month'); // use first day of month or YYYY-MM-01
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['paid', 'unpaid'])->default('unpaid');
            $table->text('notes')->nullable();
            $table->decimal('due_carried', 12, 2)->default(0); // carried forward due
            $table->timestamps();
            $table->foreign('flat_id')->references('id')->on('flats')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('bill_categories')->onDelete('cascade');
            $table->index(['owner_id', 'flat_id', 'category_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
