<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
       User::updateOrCreate(
           ['email' => 'instructor@instructor.com'],
           [
               'name' => 'Instructor',
               'password' => bcrypt('12345678'),
               'role' => 'instructor',
           ]
       );
       
       User::updateOrCreate(
           ['email' => 'admin@admin.com'],
           [
               'name' => 'Admin',
               'password' => bcrypt('12345678'),
               'role' => 'admin',
           ]
       );
    }
}
