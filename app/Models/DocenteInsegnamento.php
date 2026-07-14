<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocenteInsegnamento extends Model
{
    use HasFactory;

    protected $table = 'docente_insegnamento';
    protected $primaryKey = 'id_associazione';
    public $timestamps = false;

    protected $fillable = [
        'id_docente',
        'id_insegnamento',
    ];

    public function docente(): BelongsTo
    {
        return $this->belongsTo(
            Utente::class,
            'id_docente',
            'id_utente'
        );
    }

    public function insegnamento(): BelongsTo
    {
        return $this->belongsTo(
            Insegnamento::class,
            'id_insegnamento',
            'id_insegnamento'
        );
    }
}
