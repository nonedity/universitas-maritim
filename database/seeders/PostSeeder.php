<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\SampleData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()
            ->where('email', config('portal.admin.email'))
            ->firstOrFail();

        foreach (SampleData::posts() as $post) {
            $admin->posts()->create(Arr::except($post, ['user_id']));
        }
    }
}
