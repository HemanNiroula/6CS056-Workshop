<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            return;
        }

        $admin = User::firstOrNew(['email' => 'admin@example.com']);
        $admin->name = 'Admin';
        $admin->role = 'admin';

        if (! $admin->exists || ! Hash::check('Admin@123', $admin->password)) {
            $admin->password = 'Admin@123';
        }

        $admin->save();
    }
}
