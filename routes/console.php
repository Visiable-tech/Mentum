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

