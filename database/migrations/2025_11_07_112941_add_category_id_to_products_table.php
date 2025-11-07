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
    Schema::table('products', function (Blueprint $table) {
        // Add the new column after the 'price' column
        $table->foreignId('category_id')
              ->nullable()
              ->constrained() // This says it's a foreign key for the 'categories' table
              ->onDelete('set null'); // If a category is deleted, set product's category to null
    });
}

public function down(): void
{
    Schema::table('products', function (Blueprint $table) {
        // This lets us reverse the migration
        $table->dropForeign(['category_id']);
        $table->dropColumn('category_id');
    });
}

};
