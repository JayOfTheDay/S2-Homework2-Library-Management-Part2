<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * borrowings (borrowing_id PK) — resolves the M:N between books and
     * members. Deleting a book or member deletes its borrowings too.
     */
    public function up(): void
    {
        Schema::create('borrowings', function (Blueprint $table) {
            $table->id('borrowing_id');
            $table->foreignId('book_id')->constrained('books', 'book_id')->cascadeOnDelete();
            $table->foreignId('member_id')->constrained('members', 'member_id')->cascadeOnDelete();
            $table->date('borrow_date');
            $table->date('due_date');
            $table->date('return_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('borrowings');
    }
};
