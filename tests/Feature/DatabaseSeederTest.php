<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_stops_with_clear_message_when_admin_email_is_missing(): void
    {
        config(['portal.admin.email' => null]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_EMAIL');

        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeder_stops_with_clear_message_when_admin_password_is_missing(): void
    {
        config(['portal.admin.password' => '']);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('ADMIN_PASSWORD');

        $this->seed(DatabaseSeeder::class);
    }
}
