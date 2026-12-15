<?php

use Illuminate\Support\Facades\Artisan;
use App\Models\User;
Artisan::command('mentum:admin',function(){
    $email=$this->ask('Admin email');$name=$this->ask('Admin name');$password=$this->secret('Password (minimum 12 characters)'); if(!filter_var($email,FILTER_VALIDATE_EMAIL)||!$name||strlen($password??'')<12||User::where('email',$email)->exists()){
        $this->error('Invalid input or existing email');return 1;
    }
    $u=User::create(compact('email','name','password'));$u->assignRole('Super Admin');$this->info('Admin created');
}
);


Artisan::command('mentum:analytics-prune {--days=90} {--apply}', function(){
 $days=filter_var($this->option('days'),FILTER_VALIDATE_INT);
 if(!$days || $days<30 || $days>3650){$this->error('Days must be between 30 and 3650.');return 1;}
 $q=\Illuminate\Support\Facades\DB::table('analytics_sessions')->where('updated_at','<',now()->subDays($days));
 $this->info('Sessions eligible for deletion: '.$q->count());
 if($this->option('apply')) $this->info('Deleted: '.$q->delete());
});
