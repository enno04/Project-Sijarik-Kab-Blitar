<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // Buat Roles
        $superAdmin = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Super Admin']);
        $viewer = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'Viewer']);

        // Buat User Super Admin
        $admin = User::factory()->create([
            'name' => 'Admin Bappeda',
            'email' => 'admin@sijarik.blitar.go.id',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole($superAdmin);

        // Buat User Viewer
        $pimpinan = User::factory()->create([
            'name' => 'Pimpinan',
            'email' => 'pimpinan@sijarik.blitar.go.id',
            'password' => bcrypt('password'),
        ]);
        $pimpinan->assignRole($viewer);

        // Seed Kecamatan (Contoh 3 Kecamatan dulu dari 22)
        $districts = ['Kanigoro', 'Wlingi', 'Srengat'];
        foreach ($districts as $districtName) {
            $district = \App\Models\District::create(['name' => $districtName]);
            // Buat Desa untuk masing-masing kecamatan
            for ($i = 1; $i <= 3; $i++) {
                \App\Models\Village::create([
                    'district_id' => $district->id,
                    'name' => 'Desa ' . $districtName . ' ' . $i,
                ]);
            }
        }
    }
}
