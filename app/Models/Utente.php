<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Utente extends Authenticatable
{
    use HasFactory;

    protected $table = 'utenti';
    protected $primaryKey = 'id_utente';
    public $timestamps = false;

    protected $fillable = [
        'nome',
        'cognome',
        'email',
        'password_hash',
        'ruolo',
        'attivo',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected function casts(): array
    {
        return [
            'attivo' => 'boolean',
            'data_creazione' => 'datetime',
        ];
    }

    public function getAuthPasswordName(): string
    {
        return 'password_hash';
    }

    public function insegnamenti(): BelongsToMany
    {
        return $this->belongsToMany(
            Insegnamento::class,
            'docente_insegnamento',
            'id_docente',
            'id_insegnamento'
        )->withPivot('id_associazione');
    }

    public function appelli(): HasMany
    {
        return $this->hasMany(Appello::class, 'id_docente', 'id_utente');
    }

    public function scopeAttivi($query)
    {
        return $query->where('attivo', true);
    }

    public function scopeDocenti($query)
    {
        return $query->where('ruolo', 'docente');
    }

    public function isAdmin(): bool
    {
        return $this->ruolo === 'admin';
    }

    public function isDocente(): bool
    {
        return $this->ruolo === 'docente';
    }

    public function getNomeCompletoAttribute(): string
    {
        return trim($this->nome . ' ' . $this->cognome);
    }
}
