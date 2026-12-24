<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedAccount('admin', UserRole::Admin);
        $this->seedAccount('editor', UserRole::Editor);

        $this->call([
            PageSeeder::class,
            HeroSlideSeeder::class,
            StudyProgramSeeder::class,
            FacilitySeeder::class,
            TestimonialSeeder::class,
            SiteLinkSeeder::class,
            PostSeeder::class,
            MaritimeCourseSeeder::class,
            ShipScheduleSeeder::class,
        ]);
    }

    private function seedAccount(string $key, UserRole $role): void
    {
        User::updateOrCreate(
            ['email' => config("portal.{$key}.email")],
            [
                'name' => config("portal.{$key}.name"),
                'password' => config("portal.{$key}.password"),
                'role' => $role,
            ],
        );
    }
}
