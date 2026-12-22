<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Модератор: moderator@example.com / password
     */
    public function run(): void
    {
        $role = Role::where('name', Role::MODERATOR)->firstOrFail();

        User::updateOrCreate(
            ['email' => 'moderator@example.com'],
            [
                'name' => 'Модератор',
                'password' => 'password', // хэшируется кастом 'hashed' в модели User
                'role_id' => $role->id,
            ]
        );
    }
}
