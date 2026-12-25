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
        Schema::create('order_book', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('borrow_order_id')->constrained('borrow_orders');
            $table->foreignId('book_id')->constrained('books');
            $table->unique(['borrow_order_id', 'book_id']);
            $table->date('return_date');
            $table->date('returned_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_book');
    }
};
