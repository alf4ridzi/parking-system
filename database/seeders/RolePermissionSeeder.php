<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        Role::firstOrCreate(["name" => "admin"]);
        Role::firstOrCreate(["name" => "officer"]);
        Role::firstOrCreate(["name" => "owner"]);

        Permission::firstOrCreate(["name" => "crud_user", "guard_name" => "web"]);
        Permission::firstOrCreate(["name" => "crud_tarif_parkir", "guard_name" => "web"]);
        Permission::firstOrCreate(["name" => "crud_area_parking", "guard_name" => "web"]);
        Permission::firstOrCreate(["name" => "crud_kendaraan", "guard_name" => "web"]);
        Permission::firstOrCreate(["name" => "akses_log_aktifitas", "guard_name" => "web"]);
        Permission::firstOrCreate(["name" => "cetak_struk_parkir", "guard_name" => "web"]);
        Permission::firstOrCreate(["name" => "transaksi", "guard_name" => "web"]);
        Permission::firstOrCreate(["name" => "rekap_transaksi", "guard_name" => "web"]);
    
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        
        $adminRole = Role::findByName("admin");
        $adminRole->givePermissionTo([
            "crud_user",
            "crud_tarif_parkir",
            "crud_area_parking",
            "crud_kendaraan",
            "akses_log_aktifitas"
        ]);
        
        $officerRole = Role::findByName("officer");
        $officerRole->givePermissionTo([
            "cetak_struk_parkir",
            "transaksi"
        ]);

        $ownerRole = Role::findByName("owner");
        $ownerRole->givePermissionTo([
            "rekap_transaksi"
        ]);
    }
}
