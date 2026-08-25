<?php

use App\User;
use Illuminate\Database\Seeder;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Foundation\Auth\RegistersUsers;
class UserDefaultSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    use RegistersUsers;

    public function run()
    {
        return User::create([
            'name' => 'Administrador',
            'email' => 'asoinci@gmail.com',
            'password' => bcrypt('4s01nc1'),
        ]);
    }
}
