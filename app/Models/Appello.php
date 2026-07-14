<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appello extends Model
{
    use HasFactory;

    protected $table = 'appelli';
    protected $primaryKey = 'id_appello';

    public const CREATED_AT = 'data_creazione';
    public const UPDATED_AT = 'data_modifica';

    protected $fillable = [
        'id_sessione',
        'id_insegnamento',
        'id_docente',
        'id_aula',
        'data_appello',
        'ora_inizio',
        'ora_fine',
        'tipologia',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'data_appello' => 'date',
            'data_creazione' => 'datetime',
            'data_modifica' => 'datetime',
        ];
    }

    public function sessione(): BelongsTo
    {
        return $this->belongsTo(
            SessioneEsame::class,
            'id_sessione',
            'id_sessione'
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

    public function docente(): BelongsTo
    {
        return $this->belongsTo(
            Utente::class,
            'id_docente',
            'id_utente'
        );
    }

    public function aula(): BelongsTo
    {
        return $this->belongsTo(
            Aula::class,
            'id_aula',
            'id_aula'
        );
    }
}
