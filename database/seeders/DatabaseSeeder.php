<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@arminarekacirebon.id'],
            [
                'name' => 'Admin Arminareka Cirebon (Herlinah)',
                'password' => Hash::make('AdminArmina2026!'),
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            SiteSettingSeeder::class,
            PackageSeeder::class,
            GallerySeeder::class,
            TestimonialSeeder::class,
            LegalitySeeder::class,
        ]);
    }
}
