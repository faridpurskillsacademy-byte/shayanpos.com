<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        $password = env('ADMIN_PASSWORD');
        if ($password) {
            User::updateOrCreate(
                ['email' => env('ADMIN_EMAIL', 'contact@shayanpos.com')],
                ['name' => env('ADMIN_NAME', 'Md. Rabby Islam'),
                 'password' => Hash::make($password), 'role' => 'admin']
            );
        }
    }
}
