<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // 'role' tidak ada di $fillable, jadi harus pakai forceFill().
        // firstOrNew bikin seeder aman dijalankan berulang (tidak dobel).
        $admin = User::firstOrNew(['email' => 'admin@gmail.com']);

        $admin->forceFill([
            'name'     => 'Admin',
            'password' => '11223344', // otomatis di-hash oleh cast 'hashed'
            'role'     => 'admin',
        ])->save();
    }
}
