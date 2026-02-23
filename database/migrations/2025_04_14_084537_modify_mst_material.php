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
            $table->double('width', 10, 3)->after('length')->nullable();
            $table->double('weight', 100, 2)->after('width')->nullable();
            $table->string('it_update')->after('user_update')->nullable();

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
