<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->sentence(3);

        return [
            'category_id'       => Category::factory(),
            'skill_id'          => Skill::factory(),
            'technology_id'     => Technology::factory(),
            'name'              => $name,
            'slug'              => Str::slug($name),
            'short_description' => fake()->sentence(),
            'description'       => fake()->paragraphs(3, true),
            'status'            => 'published',
            'is_featured'       => false,
        ];
    }
}
