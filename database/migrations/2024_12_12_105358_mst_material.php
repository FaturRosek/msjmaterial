<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mst_material', function (Blueprint $table) {
            $table->id();
            $table->string('kode_baru_fg', 29);
            $table->string('id_mat_group', 2);
            $table->string('customer', 20);
            $table->string('product_name', 25);
            $table->enum('division', ['10', '20']);
            $table->string('mat_g1', 2);
            $table->string('mat_g2', 3);
            $table->string('mat_g3', 3);
            $table->string('keterangan', 255)->nullable();
            $table->double('length', 10, 2);
            $table->string('alt_uom', 3);
            $table->integer('top_load')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->string('user_create')->nullable();
            $table->string('user_update')->nullable();
            $table->enum('status', [0, 1, 2])->default(0);
            $table->enum('isactive', [0, 1])->default(1);
        });

        DB::statement("
            CREATE TABLE mst_mrp_controller (
                mat_group VARCHAR(2) NOT NULL,
                mrp_controller VARCHAR(3) NOT NULL,
                deskripsi VARCHAR(255) NOT NULL,
                PRIMARY KEY (mat_group, mrp_controller)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mst_material');
        Schema::dropIfExists('mst_mrp_controller');
    }
};
