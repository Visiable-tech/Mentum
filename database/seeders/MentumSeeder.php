<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
class MentumSeeder extends Seeder {
public function run(): void {
foreach(require __DIR__.'/batch-source.php' as $slug=>$data) DB::table('batches')->insertOrIgnore(['slug'=>$slug,'content'=>json_encode($data),'created_at'=>now(),'updated_at'=>now()]);
foreach(['dashboard.view','users.manage','leads.view','courses.view'] as $p) Permission::findOrCreate($p,'web');
Role::findOrCreate('Super Admin','web')->syncPermissions(Permission::all());
Role::findOrCreate('Counsellor','web')->syncPermissions(['dashboard.view','leads.view']);
Role::findOrCreate('Content Editor','web')->syncPermissions(['dashboard.view','courses.view']);
Role::findOrCreate('SEO Manager','web')->syncPermissions(['dashboard.view']);
}
}