<?php

namespace Database\Factories;

use App\Models\InventoryItem;
use Illuminate\Database\Eloquent\Factories\Factory;

class InventoryItemFactory extends Factory
{
    protected $model = InventoryItem::class;

    public function definition()
    {
        return [
            'name' => $this->faker->word(),
            'sku' => strtoupper($this->faker->unique()->bothify('???-####')),
            'description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 10, 1000),
            'low_stock_threshold' => $this->faker->numberBetween(3, 10),
        ];
    }
}