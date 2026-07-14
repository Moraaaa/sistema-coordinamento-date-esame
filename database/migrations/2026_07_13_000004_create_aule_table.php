<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aule', function (Blueprint $table) {
            $table->increments('id_aula');
            $table->string('nome', 100);
            $table->string('edificio', 100)->nullable();
            $table->integer('capienza');
            $table->string('note', 300)->nullable();
            $table->boolean('attiva')->default(true);
        });

        DB::statement(
            'ALTER TABLE aule
             ADD CONSTRAINT chk_capienza CHECK (capienza > 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('aule');
    }
};
