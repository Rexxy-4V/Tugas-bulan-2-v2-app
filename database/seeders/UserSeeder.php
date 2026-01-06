<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Role as GlobalRole;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $staff = User::create([
            'name' => 'Staff Admin',
            'email' => 'staff@gmail.com',
            'password' => bcrypt('staff12345'),
        ]);
        $staff->roles()->attach(Role::where('name', 'staf')->first());
    }
}
