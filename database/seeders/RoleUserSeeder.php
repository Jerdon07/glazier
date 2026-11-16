<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        /* Owner */
        $owner = User::factory()->create([
            'name' => 'Jerdon Litaoen',
            'email' => 'jdlitaoen@gmail.com',
        ]);
        $owner->roles()->attach(
            Role::where('name', 'owner')->first()
        );

        /* Customer */
        $customer = User::factory()->create([
            'name' => 'Jerixon Litaoen',
            'email' => 'jxlitaoen@gmail.com',
        ]);
        $customer->roles()->attach(
            Role::where('name', 'customer')->first()
        );

        $users = User::factory(9)->create();
        foreach ($users as $user) {
            $user->roles()->attach(
                Role::where('name', 'customer')->first(),
            );
        }
    }
}
