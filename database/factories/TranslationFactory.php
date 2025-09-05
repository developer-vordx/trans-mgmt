<?php

namespace Database\Factories;


use App\Models\Translation;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\TranslationKey;
use App\Models\Locale;

/**
 * @extends Factory<Translation>
 */
class TranslationFactory extends Factory
{
    protected $model = Translation::class;

    public function definition(): array
    {
        return [
            'translation_key_id' => TranslationKey::factory(),
            'locale_id' => Locale::factory(),
            'content' => $this->faker->sentence,
            'version' => 1,
        ];
    }
}
