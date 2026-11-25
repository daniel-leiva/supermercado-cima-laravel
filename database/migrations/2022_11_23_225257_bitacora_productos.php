<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bitacora_productos', function(Blueprint $table){
            $table->engine='InnoDB';
            $table->bigIncrements('id');
            $table->string('nombre');
            $table->longText('descripcion');
            $table->integer('cantidad');
            $table->string('marca');
            $table->decimal('precio');
            $table->string('descuento');
            $table->timestamps();
            $table->bigInteger('categoria_id')->unsigned();
            $table->foreign('categoria_id')->references('id')->on('categorias')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
