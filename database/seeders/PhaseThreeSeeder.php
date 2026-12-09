<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
class PhaseThreeSeeder extends Seeder {
public function run(): void {
foreach(['cms.manage','courses.manage'] as $p){$permission=Permission::findOrCreate($p,'web');foreach(['Super Admin','Content Editor'] as $role) Role::findOrCreate($role,'web')->givePermissionTo($permission);}
app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();
}}
