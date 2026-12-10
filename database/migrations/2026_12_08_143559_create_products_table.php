<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->char('id', 5)->primary();
            $table->char('category_id', 5);
            $table->string('name');
            $table->text('description');
            $table->integer('price');
            $table->integer('stock');
            $table->string('image');
            $table->timestamps();

            // Add the category key after creating categories.
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
