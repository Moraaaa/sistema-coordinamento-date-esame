<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('corsi_studio', function (Blueprint $table) {
            $table->increments('id_corso');
            $table->string('nome', 150);
            $table->string('descrizione', 500)->nullable();
            $table->boolean('attivo')->default(true);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('corsi_studio');
    }
};
