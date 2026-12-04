<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = new User;
        $user->document = 81739204;
        $user->fullname = 'Steve Rogers';
        $user->gender = 'Male';
        $user->birthdate = '1918-07-04';
        $user->photo = '/images/men_31.jpg';
        $user->phone = '68204142394';
        $user->email = 'capiamerica@gmail.com';
        $user->password = bcrypt('capitanamerica');
        $user->role = 'Administrator';
        $user->save();

        $user = new User;
        $user->document = 81739205; // antes repetía el documento de Steve (campo único)
        $user->fullname = 'Tony Stark';
        $user->gender = 'Male';
        $user->birthdate = '1970-05-29';
        $user->photo = '/images/men_75.jpg';
        $user->phone = '688327492';
        $user->email = 'ironman@gmail.com';
        $user->password = bcrypt('ironman');
        $user->save();
    }
}
