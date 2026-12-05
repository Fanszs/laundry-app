<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Mengambil data role
        $ownerRole = Role::where('name', 'owner')->firstOrFail();
        $adminRole = Role::where('name', 'admin_cabang')->firstOrFail();
        $kasirRole = Role::where('name', 'kasir')->firstOrFail();
        $operatorRole = Role::where('name', 'operator')->firstOrFail();

        // Mengambil data cabang
        $bjm = Branch::where('code', 'BJM')->firstOrFail();
        $smd = Branch::where('code', 'SMD')->firstOrFail();

        // 1. Owner - akses semua cabang
        $owner = User::updateOrCreate(
            ['email' => 'owner@laundry.test'],
            [
                'name' => 'Pemilik Usaha',
                'password' => Hash::make('password'),
                'role_id' => $ownerRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $owner->branches()->syncWithoutDetaching([
            $bjm->id => ['is_default' => true],
            $smd->id => ['is_default' => false],
        ]);

        // 2. Admin Cabang Banjarmasin
        $adminA = User::updateOrCreate(
            ['email' => 'admin.bjm@laundry.test'],
            [
                'name' => 'Admin Banjarmasin',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $adminA->branches()->syncWithoutDetaching([
            $bjm->id => ['is_default' => true],
        ]);

        // 3. Kasir Cabang Banjarmasin
        $kasirA = User::updateOrCreate(
            ['email' => 'kasir.bjm@laundry.test'],
            [
                'name' => 'Kasir Banjarmasin',
                'password' => Hash::make('password'),
                'role_id' => $kasirRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $kasirA->branches()->syncWithoutDetaching([
            $bjm->id => ['is_default' => true],
        ]);

        // 4. Kasir Cabang Samarinda
        $kasirB = User::updateOrCreate(
            ['email' => 'kasir.smd@laundry.test'],
            [
                'name' => 'Kasir Samarinda',
                'password' => Hash::make('password'),
                'role_id' => $kasirRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $kasirB->branches()->syncWithoutDetaching([
            $smd->id => ['is_default' => true],
        ]);

        // 5. Operator Cabang Banjarmasin
        $operator = User::updateOrCreate(
            ['email' => 'operator.bjm@laundry.test'],
            [
                'name' => 'Operator Banjarmasin',
                'password' => Hash::make('password'),
                'role_id' => $operatorRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        $operator->branches()->syncWithoutDetaching([
            $bjm->id => ['is_default' => true],
        ]);
    }
}