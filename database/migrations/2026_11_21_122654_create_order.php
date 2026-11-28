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
        Schema::create('order', function (Blueprint $table) {
            $table->id('order_id')->unsigned();
            $table->foreignId('customer_id')
                  ->references('id')
                  ->on('m_customer')
                  ->nullable();  
            $table->foreignId('material_id')
                  ->references('material_id')
                  ->on('m_material')
                  ->nullable();  
            $table->foreignId('uom_id')
                  ->references('uom_id')
                  ->on('m_uom')
                  ->nullable();  
            $table->foreignId('jns_order_id')
                  ->references('jns_order_id')
                  ->on('jenis_order')
                  ->nullable();  
            $table->foreignId('plant')
                  ->references('id')
                  ->on('m_lokasi')
                  ->nullable();                    
            $table->foreignId('shipto')
                  ->references('id')
                  ->on('m_lokasi')
                  ->nullable();
            $table->foreignId('jns_fleet_id')
                  ->references('jns_fleet_id')
                  ->on('jenis_fleet')
                  ->nullable();  
            $table->string('order_number', 15);
            $table->date('order_date');
            $table->date('tgl_kirim');
            $table->dateTime('tgl_rencana_kedatangan')->nullable();
            $table->date('tgl_expired');
            $table->decimal('qty', 10,2)->nullable();     
            $table->decimal('ton_qty', 10,2)->nullable();   
            $table->decimal('qty_rilis', 10,2)->nullable();     
            $table->decimal('ton_qty_rilis', 10,2)->nullable();             
            $table->decimal('qty_sisa', 10,2)->nullable();     
            $table->decimal('ton_qty_sisa', 10,2)->nullable();           
            $table->string('order_kategori',2)->nullable();              
            $table->string('order_status',2)->nullable();              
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
        Schema::dropIfExists('order');
    }
};
