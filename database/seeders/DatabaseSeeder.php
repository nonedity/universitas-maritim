<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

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
        $email = config("portal.{$key}.email");
        $password = config("portal.{$key}.password");
        $prefix = strtoupper($key);
        $missing = [];

        if (blank($email)) {
            $missing[] = "{$prefix}_EMAIL";
        }

        if (blank($password)) {
            $missing[] = "{$prefix}_PASSWORD";
        }

        if ($missing !== []) {
            throw new RuntimeException(
                "Cannot seed {$key} account: missing environment variable(s) ".implode(', ', $missing).'.',
            );
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => config("portal.{$key}.name"),
                'password' => $password,
                'role' => $role,
            ],
        );
    }
}
