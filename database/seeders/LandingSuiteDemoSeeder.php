<?php

namespace Espgcode\LandingSuite\Database\Seeders;

use Espgcode\LandingSuite\Models\Slider;
use Illuminate\Database\Seeder;

class LandingSuiteDemoSeeder extends Seeder
{
    public function run(): void
    {
        $slider = Slider::query()->firstOrCreate(
            ['slug' => 'home-page'],
            ['name' => 'Home Page', 'status' => 'Active']
        );

        if ($slider->slides()->count() === 0) {
            $slider->slides()->createMany([
                [
                    'title_text' => 'Welcome to our Salon',
                    'title_font_size' => 44,
                    'title_font_color' => '#000000',
                    'title_direction' => 'Left',
                    'title_animation' => 'fadeIn',
                    'title_delay' => 0.2,
                    'sub_title_text' => 'Nails & Beauty',
                    'sub_title_font_size' => 20,
                    'sub_title_font_color' => '#000000',
                    'sub_title_direction' => 'Left',
                    'sub_title_animation' => 'fadeInUp',
                    'sub_title_delay' => 0.3,
                    'description_title_text' => 'Book your appointment today.',
                    'description_title_font_size' => 16,
                    'description_title_font_color' => '#000000',
                    'description_title_direction' => 'Left',
                    'description_title_animation' => 'fadeIn',
                    'description_title_delay' => 0.4,
                    'button_title' => 'Book Now',
                    'button_link' => '#booking',
                    'button_position' => 'Left',
                    'button_animation' => 'fadeIn',
                    'button_delay' => 0.5,
                    'is_open_in_new_window' => 'No',
                ],
            ]);
        }
    }
}
