<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Unit>
 */
class UnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $cameraBrands = [
            'Sony' => ['A6000', 'A7III', 'A7IV', 'FX3'],
            'Canon' => ['EOS R5', 'EOS R6', '90D'],
            'Nikon' => ['Z6 II', 'Z7 II', 'D7500'],
            'Fujifilm' => ['X-T30', 'X-T4'],
            'Panasonic' => ['GH5', 'S1H'],
        ];

        $brand = $this->faker->randomElement(array_keys($cameraBrands));
        $model = $this->faker->randomElement($cameraBrands[$brand]);
        /**
         * fillable *
         * 'name',
        'brand_id',
        'category_id',
        'terms_and_conditions_id',
        'slug',
        'price_per_day',
        'stock',
        'is_ready',
        'description',
        'kelengkapan'
        */
        return [
            'name' => $model,
            'brand_id' => fake()->randomElement(Brand::pluck('id')->toArray()),
            'category_id' => fake()->randomElement(Category::pluck('id')->toArray()),
            'terms_and_conditions_id' => null,
            'slug' => Str::slug($brand . '-' . $model),
            'price_per_day' => fake()->randomElement([100000, 200000, 300000, 400000, 500000]),
            'stock' => fake()->numberBetween(1, 10),
            'is_ready' => fake()->boolean(),
            'description' => fake()->paragraph(),
            'kelengkapan' => json_encode(['Charger', 'Baterai', 'Tas', 'Memori card 8GB']),

        ];
    }
}