<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('utenti', function (Blueprint $table) {
            $table->increments('id_utente');
            $table->string('nome', 100);
            $table->string('cognome', 100);
            $table->string('email', 150)->unique();
            $table->string('password_hash', 255);
            $table->enum('ruolo', ['admin', 'docente']);
            $table->boolean('attivo')->default(true);
            $table->timestamp('data_creazione')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('utenti');
    }
};
