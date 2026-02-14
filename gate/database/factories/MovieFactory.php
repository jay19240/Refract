<?php

namespace Database\Factories;

use App\Models\Genre;
use App\Models\Subgenre;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Movie>
 */
class MovieFactory extends Factory
{
    public $qualities = ['SD', 'HD'];

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->name(),
            'description' => fake()->text(),
            'year' => fake()->year(),
            'quality' => $this->qualities[random_int(0, 1)],
            'views' => random_int(1, 100000),
            'note' => random_int(1, 10),
            'keyviewer' => Str::random(5),
            'genre_id' => random_int(1, Genre::count()),
            'subgenre_id' => random_int(1, Subgenre::count())
        ];
    }
}