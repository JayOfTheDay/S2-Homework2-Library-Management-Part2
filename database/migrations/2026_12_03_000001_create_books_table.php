<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * books (book_id PK) — from the HW1 ER diagram, plus isbn, category
     * and shelf which the Books pages need.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id('book_id');
            $table->string('isbn', 20)->unique();
            $table->string('title');
            $table->string('author');
            $table->string('category', 50);
            $table->integer('published_year');
            $table->integer('copies_available')->default(0);
            $table->string('shelf', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
