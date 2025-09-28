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
        Schema::table('subcategories', function (Blueprint $table) {
            $table->integer('start_reading')->nullable();
            $table->integer('end_reading')->nullable();
            $table->integer('consumption')->nullable(); // end - start
            $table->decimal('fee_per_unit', 8, 2)->nullable(); // თერთრი
            $table->decimal('final_usage', 12, 2)->nullable(); // consumption * fee
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subcategories', function (Blueprint $table) {
            //
        });
    }
};
