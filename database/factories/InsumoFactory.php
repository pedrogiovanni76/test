<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Fornecedor;
use App\Models\Cenario;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Insumo>
 */
class InsumoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cenario_id'     => Cenario::factory(),
            'nome'           => $this->faker->words(2, true),
            'tipo'           => $this->faker->randomElement(['matéria-prima','serviço','componente']),
            'unidade_medida' => $this->faker->randomElement(['un','kg','m','l']),
            'custo_unitario' => $this->faker->randomFloat(2, 1, 9999),
            'fornecedor_id'  => $this->faker->boolean(70) ? Fornecedor::factory() : null,
        ];
    }
}
