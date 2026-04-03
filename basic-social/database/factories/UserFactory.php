<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;

    protected static ?string $password;

    public function definition(): array
    {
        $firstName  = fake()->firstName();
        $lastName   = fake()->lastName();
        $username   = strtolower($firstName) . '_' . strtolower(preg_replace('/[^a-zA-Z]/', '', $lastName)) . fake()->numberBetween(1, 99);

        $bios = [
            'Yazılım geliştirici ve teknoloji meraklısı.',
            'Fotoğrafçılık ve seyahat tutkunuyum.',
            'Müzik dinlemek, kitap okumak, kod yazmak.',
            'Full-stack developer | Açık kaynak severim.',
            'Doğa yürüyüşü ve kamp yapmayı seviyorum.',
            'UI/UX tasarımcısı, güzel arayüzler peşinde.',
            'Kahve olmadan kod yazılmaz diyenlerden.',
            'Öğrenmeyi, öğretmeyi ve paylaşmayı seviyorum.',
            'Linux kullanıcısı ve özgür yazılım savunucusu.',
            'Oyun geliştirme tutkunu, indie dev.',
        ];

        return [
            'name'              => $firstName . ' ' . $lastName,
            'username'          => $username,
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'),
            'bio'               => fake()->randomElement($bios),
            'remember_token'    => Str::random(10),
        ];
    }
}
