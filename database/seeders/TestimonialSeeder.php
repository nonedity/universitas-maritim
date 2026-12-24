<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use App\Support\SampleData;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SampleData::testimonials() as $testimonial) {
            Testimonial::query()->create($testimonial);
        }
    }
}
