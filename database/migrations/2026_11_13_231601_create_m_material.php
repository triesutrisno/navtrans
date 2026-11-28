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
        Schema::create('m_material', function (Blueprint $table) {
            $table->id('material_id')->unsigned();
            $table->foreignId('uom_id')
                  ->references('uom_id')
                  ->on('m_uom')
                  ->nullable();   
            $table->string('material_kode', 10);
            $table->string('material_nama', 100);
            $table->string('material_status',2);
            $table->string('flag_deleted',2)->nullable();
            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('m_material');
    }
};
