<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $hasCategoryKey = collect(Schema::getForeignKeys('products'))
            ->contains(fn ($key) => in_array('category_id', $key['columns']));

        if (! $hasCategoryKey) {
            Schema::table('products', function (Blueprint $table) {
                $table->foreign('category_id')->references('id')->on('categories');
            });
        }

        Schema::table('transaction_details', function (Blueprint $table) {
            $table->string('product_name')->nullable();
        });

        foreach (DB::table('products')->select('id', 'name')->get() as $product) {
            DB::table('transaction_details')->where('product_id', $product->id)
                ->update(['product_name' => $product->name]);
        }

        Schema::create('id_sequences', function (Blueprint $table) {
            $table->string('name')->primary();
            $table->unsignedInteger('number')->default(0);
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->integer('expiration');
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('owner');
            $table->integer('expiration');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cache_locks');
        Schema::dropIfExists('cache');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('id_sequences');
        Schema::table('transaction_details', function (Blueprint $table) {
            $table->dropColumn('product_name');
        });
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });
    }
};
