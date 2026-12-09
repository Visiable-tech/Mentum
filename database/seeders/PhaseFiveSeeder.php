<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
class PhaseFiveSeeder extends Seeder {
public function run():void {
$p=Permission::findOrCreate('analytics.view','web');
foreach(['Super Admin','SEO Manager'] as $name) Role::findOrCreate($name,'web')->givePermissionTo($p);
}
}