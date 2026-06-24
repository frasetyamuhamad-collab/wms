<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\Role;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $roles = collect([
            ['role_name' => 'super_admin', 'display_name' => 'Super Admin'],
            ['role_name' => 'admin_gudang', 'display_name' => 'Admin Gudang'],
            ['role_name' => 'supervisor_gudang', 'display_name' => 'Supervisor Gudang'],
        ])->map(fn ($role) => Role::updateOrCreate(['role_name' => $role['role_name']], $role));

        \App\Models\User::updateOrCreate(['username' => 'superadmin'], [
            'name' => 'Super Admin',
            'email' => 'superadmin@wms.local',
            'password' => Hash::make('password'),
            'role_id' => $roles->firstWhere('role_name', 'super_admin')->id,
        ]);

        \App\Models\User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Admin Gudang',
            'email' => 'admin@wms.local',
            'password' => Hash::make('password'),
            'role_id' => $roles->firstWhere('role_name', 'admin_gudang')->id,
        ]);

        \App\Models\User::updateOrCreate(['username' => 'spv'], [
            'name' => 'Supervisor Gudang',
            'email' => 'spv@wms.local',
            'password' => Hash::make('password'),
            'role_id' => $roles->firstWhere('role_name', 'supervisor_gudang')->id,
        ]);

        $rawMaterial = Category::updateOrCreate(['name' => 'Raw Material'], [
            'description' => 'Bahan baku produksi',
        ]);

        $packaging = Category::updateOrCreate(['name' => 'Packaging'], [
            'description' => 'Material kemasan',
        ]);

        Supplier::updateOrCreate(['name' => 'PT Sumber Logistik'], [
            'address' => 'Jakarta',
            'pic' => 'Budi Santoso',
            'phone' => '021-555-0199',
            'email' => 'sales@sumberlogistik.test',
        ]);

        Item::updateOrCreate(['item_code' => 'RM-001'], [
            'item_name' => 'Biji Plastik PP',
            'category_id' => $rawMaterial->id,
            'unit' => 'Kg',
            'rack_location' => 'A-01',
            'minimum_stock' => 100,
            'current_stock' => 250,
        ]);

        Item::updateOrCreate(['item_code' => 'PK-001'], [
            'item_name' => 'Karton Box Medium',
            'category_id' => $packaging->id,
            'unit' => 'Pcs',
            'rack_location' => 'B-02',
            'minimum_stock' => 50,
            'current_stock' => 40,
        ]);
    }
}
