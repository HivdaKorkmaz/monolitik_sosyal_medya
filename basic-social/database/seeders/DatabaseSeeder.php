<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 10 test kullanıcısı
        $users = User::factory(10)->create();

        // Her kullanıcıya 4 gönderi (toplam 40)
        $users->each(function (User $user) {
            Post::factory(4)->create(['user_id' => $user->id]);
        });
    }
}
