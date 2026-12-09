<?php

namespace Database\Factories;

use App\Models\GalleryAlbum;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class GalleryAlbumFactory extends Factory
{
    protected $model = GalleryAlbum::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence,
            'description' => $this->faker->paragraph,
            'status' => 'published',
            'featured' => false,
            'author_id' => User::factory(),
            'published_at' => now(),
        ];
    }
}
