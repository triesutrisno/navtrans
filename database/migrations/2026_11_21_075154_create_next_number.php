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
        Schema::create('next_number', function (Blueprint $table) {
            $table->id('next_id')->unsigned();
            $table->foreignId('jns_order_id')
                  ->references('jns_order_id')
                  ->on('jenis_order')
                  ->nullable();  
            $table->string('tahun', 4);
            $table->integer('last_number_so')->nullable(); 
            $table->integer('last_number_shipment')->nullable();   
            $table->string('status',2);                 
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
        Schema::dropIfExists('next_number');
    }
};
