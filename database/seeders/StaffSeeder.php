<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $superAdminRole = Role::firstOrCreate(['name' => 'Super Admin']);
        $marketingRole = Role::firstOrCreate(['name' => 'Marketing Executive']);

        $shafi = User::updateOrCreate(
            ['email' => 'shafi@lilacinfotech.com'],
            [
                'name' => 'Shafi',
                'phone' => '8360139952',
                'password' => Hash::make('password'),
            ]
        );
        $shafi->assignRole($superAdminRole);

        $mehfil = User::updateOrCreate(
            ['email' => 'mehfil@lilacinfotech.com'],
            [
                'name' => 'Mehfil',
                'phone' => '9633105505',
                'password' => Hash::make('password'),
            ]
        );
        $mehfil->assignRole($superAdminRole);

        $abhijith = User::updateOrCreate(
            ['email' => 'abhijith@lilacinfotech.com'],
            [
                'name' => 'Abhijith',
                'phone' => '9539205530',
                'password' => Hash::make('password'),
            ]
        );
        $abhijith->assignRole($marketingRole);
    }
}
