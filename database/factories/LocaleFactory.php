<?php

namespace Database\Factories;

use App\Models\Locale;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Locale>
 */
class LocaleFactory extends Factory
{
    protected $model = Locale::class;

    public function definition(): array
    {
        $code = $this->faker->unique()->languageCode;
        return [
            'code' => $code,
            'name' => ucfirst($this->faker->language),
        ];
    }
}
