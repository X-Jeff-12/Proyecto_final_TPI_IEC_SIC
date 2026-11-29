<?php
use Illuminate\Support\Facades\Artisan;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
Artisan::command('sic:usuario {email} {name=Administrador}', function (string $email, string $name) {
    $role = $this->choice('Rol del usuario', ['admin', 'editor', 'viewer'], 1);
    $pwd = $this->secret('Contraseña del usuario (mínimo 8 caracteres)');
    if (strlen((string)$pwd) < 8) { $this->error('Contraseña demasiado corta'); return 1; }
    User::updateOrCreate(['email'=>$email], ['name'=>$name, 'password'=>Hash::make($pwd), 'role'=>$role]);
    $this->info("Usuario creado/actualizado: {$email} (rol: {$role})");
    return 0;
})->purpose('Crear o actualizar usuario con rol interactivo');
