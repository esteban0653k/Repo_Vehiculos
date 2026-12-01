<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
//holo
return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehiculos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("usuario_id");
            $table->string("placa", 15)->unique();
            $table->string("marca", 80);
            $table->string("modelo", 80);
            $table->integer("anio");
            $table->string("color", 50);
            $table->string("tipo", 50);
            $table->boolean("estado")->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->foreign("usuario_id")->references("id")->on("usuarios")->onDelete("cascade");
        });
    }
   //hhs
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("vehiculos");
    }

};
