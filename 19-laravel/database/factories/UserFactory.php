<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // 1. Primero se elige el género
        $gender = fake()->randomElement(['Male', 'Female']);
        $fakerGender = $gender === 'Male' ? 'male' : 'female';

        return [
            'document' => fake()->unique()->numerify('75######'),
            // 2. El nombre coincide con el género
            'fullname' => fake()->firstName($fakerGender) . ' ' . fake()->lastName(),
            'gender' => $gender,
            'birthdate' => fake()->date('Y-m-d'),
            // 3. La foto coincide con el género
            'photo' => $this->pickPhoto($gender),
            'phone' => fake()->numerify('320#######'),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => bcrypt('12345'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Elige una foto de public/images según el género:
     * hombres -> men_N.jpg, mujeres -> women_N.jpg.
     * Usa las fotos que ya existen en la carpeta (sin descargar nada),
     * así TODOS los usuarios quedan con foto.
     * Devuelve una ruta desde la raíz del sitio (/images/men_23.jpg),
     * que funciona igual en cualquier host o puerto.
     */
    private function pickPhoto(string $gender): string
    {
        $folder = $gender === 'Male' ? 'men' : 'women';
        $dir    = public_path('images');

        $existing = glob("{$dir}/{$folder}_*.jpg") ?: [];

        if (!empty($existing)) {
            return '/images/' . basename(fake()->randomElement($existing));
        }

        // Respaldo: si la carpeta está vacía, descarga una foto del género correcto
        $number   = fake()->numberBetween(0, 99);
        $fileName = "{$folder}_{$number}.jpg";

        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        try {
            $response = Http::timeout(15)
                ->get("https://randomuser.me/api/portraits/{$folder}/{$number}.jpg");

            if ($response->successful()) {
                file_put_contents("{$dir}/{$fileName}", $response->body());
                return "/images/{$fileName}";
            }
        } catch (\Throwable $e) {
            // sin internet: se queda con la foto por defecto
        }

        return 'no-photo';
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
