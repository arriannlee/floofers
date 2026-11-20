<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Colour;

class ColourSeeder extends Seeder
{
    public function run(): void
    {
        $colours = [
            ['colour_name' => 'Electric Blue', 'colour' => '#0182D8'],
            ['colour_name' => 'Midnight Black', 'colour' => '#141414'],
            ['colour_name' => 'Glow Green', 'colour' => '#3FD102'],
            ['colour_name' => 'Tangerine Twist', 'colour' => '#EA3901'],
            ['colour_name' => 'Candy Pink', 'colour' => '#E30464'],
            ['colour_name' => 'Neon Purple', 'colour' => '#8704BB'],
            ['colour_name' => 'Ruby Red', 'colour' => '#CC020C'],
            ['colour_name' => 'Sunshine Yellow', 'colour' => '#F1C702'],
        ];

        foreach ($colours as $colour) {
            Colour::updateOrCreate(
                ['colour_name' => $colour['colour_name']],
                ['colour' => $colour['colour']]
            );
        }
    }
}
