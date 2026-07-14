<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Insegnamento extends Model
{
    use HasFactory;

    protected $table = 'insegnamenti';
    protected $primaryKey = 'id_insegnamento';
    public $timestamps = false;

    protected $fillable = [
        'id_corso',
        'nome',
        'anno',
        'semestre',
        'cfu',
        'attivo',
    ];

    protected function casts(): array
    {
        return [
            'anno' => 'integer',
            'semestre' => 'integer',
            'cfu' => 'integer',
            'attivo' => 'boolean',
        ];
    }

    public function corso(): BelongsTo
    {
        return $this->belongsTo(
            CorsoStudio::class,
            'id_corso',
            'id_corso'
        );
    }

    public function docenti(): BelongsToMany
    {
        return $this->belongsToMany(
            Utente::class,
            'docente_insegnamento',
            'id_insegnamento',
            'id_docente'
        )->withPivot('id_associazione');
    }

    public function appelli(): HasMany
    {
        return $this->hasMany(
            Appello::class,
            'id_insegnamento',
            'id_insegnamento'
        );
    }

    public function scopeAttivi($query)
    {
        return $query->where('attivo', true);
    }
}
