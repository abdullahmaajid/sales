<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin Sales',
            'email' => 'admin@daihatsu-wonosobo.my.id',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        $this->call([
            CoverageAreaSeeder::class,
            CarSeeder::class,
            PromoSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
