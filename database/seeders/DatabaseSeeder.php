<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@brick.com'], [
            'name' => 'Admin', 'password' => 'Admin@123', 'role' => 'admin',
        ]);
        User::updateOrCreate(['email' => 'driver@brick.com'], [
            'name' => 'Demo Driver', 'password' => 'Driver@123', 'role' => 'driver',
            'phone' => '9999999999', 'vehicle_no' => 'GJ01AB1234',
        ]);
    }
}
