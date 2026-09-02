<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $superAdmin = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Super Admin']);
        $viewer = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Viewer']);

        $admin = User::firstOrCreate(
            ['email' => 'supersijarik@sijarik.blitar.go.id'],
            [
                'name' => 'supersijarik',
                'password' => bcrypt('password'),
            ]
        );
        $admin->syncRoles([$superAdmin]);

        $viewerUser = User::firstOrCreate(
            ['email' => 'adminsijarik@sijarik.blitar.go.id'],
            [
                'name' => 'adminsijarik',
                'password' => bcrypt('password'),
            ]
        );
        $viewerUser->syncRoles([$viewer]);

        $this->call([
            LocationSeeder::class,
            // SampleDataSeeder::class,
        ]);
    }
}
