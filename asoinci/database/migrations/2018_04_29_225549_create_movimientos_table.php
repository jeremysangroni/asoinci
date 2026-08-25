<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMovimientosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('movimientos', function (Blueprint $table) {
            $table->increments('codmov');
            $table->date('fecha');
            $table->text('gross');
            $table->text('dolar');
            $table->text('espectator');
            $table->text('week');
            $table->text('wknd');
            $table->text('yearwk');
            $table->text('meswk');
            $table->integer('codciu');
            $table->integer('codcin');
            $table->integer('codpel');
            $table->string('formato');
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
        Schema::dropIfExists('movimientos');
    }
}
