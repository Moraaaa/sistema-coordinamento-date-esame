<?php

namespace Database\Factories;

use App\Models\Utente;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends Factory<Utente>
 */
class UtenteFactory extends Factory
{
    protected $model = Utente::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->firstName(),
            'cognome' => fake()->lastName(),
            'email' => fake()->unique()->safeEmail(),
            'password_hash' => Hash::make('password'),
            'ruolo' => 'docente',
            'attivo' => true,
        ];
    }

    public function amministratore(): static
    {
        return $this->state(fn (): array => [
            'ruolo' => 'admin',
        ]);
    }

    public function inattivo(): static
    {
        return $this->state(fn (): array => [
            'attivo' => false,
        ]);
    }
}
