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
        $this->call([
            UsersTableSeeder::class, // Сидер для создания пользователей
            SubjectsTableSeeder::class,
            GroupsTableSeeder::class, // Сидер для создания групп
           // MarksTableSeeder::class, // Сидер для создания оценок
        ]);
    }
}
