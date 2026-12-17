<?php
use Illuminate\Database\Migrations\Migration;use Spatie\Permission\Models\Permission;use Spatie\Permission\Models\Role;
return new class extends Migration {public function up():void{$p=Permission::findOrCreate('exam.manage','web');foreach(['Super Admin','Exam Manager'] as $n)Role::findOrCreate($n,'web')->givePermissionTo($p);app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();}public function down():void{Permission::where('name','exam.manage')->where('guard_name','web')->delete();app(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();}};
