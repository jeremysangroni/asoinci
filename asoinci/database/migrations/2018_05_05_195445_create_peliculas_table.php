<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePeliculasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('peliculas', function (Blueprint $table) {
            $table->increments('codpel');
            $table->text('formato');
            $table->text('name_ing');
            $table->text('name_esp');
            $table->text('sello');
            $table->date('fecha_est');
            $table->integer('cod_sc');
            $table->text('copias');
            $table->integer('cod_distribucion');
            $table->integer('venezolana');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('peliculas');
    }
}
