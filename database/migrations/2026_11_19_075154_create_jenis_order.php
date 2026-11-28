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
        Schema::create('jenis_order', function (Blueprint $table) {
            $table->id('jns_order_id')->unsigned();
            $table->string('jns_order_kode', 10);
            $table->string('jns_order_nama', 100);
            $table->string('jns_order_keterangan', 150);
            $table->string('prefix_order', 3);
            $table->string('prefix_shipment', 2);
            $table->string('jns_order_status',2);            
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
         // Hapus foreign key terlebih dahulu
        //Schema::table('order', function (Blueprint $table) {
        //    $table->dropForeign(['jns_order_id']);
        //});

        // Hapus Tabel
        Schema::dropIfExists('jenis_order');
    }
};
