<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Creamos manualmente admin
        $user = new User();
        $user->name = "ADMIN";
        $user->lastName = "ADMIN";
        $user->dni = "48261324R";
        $user->email = "admin@baleartrek.com";
        $user->email_verified_at = null;
        $user->phone = "672926573";
        $user->password = Hash::make('12345678');
        $user->role_id = Role::where('name', 'admin')->value('id');
        $user->save();



        // Insertamos JSON
        $jsonData = file_get_contents('c:\\temp\\baleartrek\\users.json');
        $users = json_decode($jsonData, true);
        $roleId = Role::where('name', 'guia')->value('id');

        // Insertar cada registro en la tabla
        foreach ($users['usuaris']['usuari'] as $user) {
            User::create([
                'name'          => strtoupper($user['nom']),
                'lastname'      => strtoupper($user['llinatges']),
                'dni'           => $user['dni'],
                'phone'         => $user['telefon'],
                'email'         => strtolower($user['email']),
                'password'      => Hash::make($user['password']),
                'role_id'       => $roleId,
            ]);
        }
    }
}
