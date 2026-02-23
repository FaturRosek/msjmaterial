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
      Schema::table('mst_material', function (Blueprint $table) {
           $table->decimal('width', 10, 3)->nullable()->change();
           $table->decimal('weight', 10, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mst_material', function (Blueprint $table) {
            //
        });
    }
};
