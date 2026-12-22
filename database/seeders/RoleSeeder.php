<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::updateOrCreate(['name' => Role::MODERATOR], ['title' => 'Модератор']);
        Role::updateOrCreate(['name' => Role::READER], ['title' => 'Читатель']);
    }
}
