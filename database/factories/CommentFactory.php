<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Writeup;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'writeup_id' => Writeup::factory(),
            'body' => fake()->randomElement([
                'Nice writeup, clear and easy to follow.',
                'I got stuck on this step, thanks for explaining it.',
                'Did you try the same approach with a different wordlist?',
                'The lesson at the end is the most important part.',
            ]),
        ];
    }
}
