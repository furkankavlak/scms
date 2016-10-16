<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
      DB::table('users')->insert([
          'group_id' => 10,
          'department_id' => 1,
          'grade' => 3,
          'gender' => 1,
          'student_number' => '20130601026',
          'name' => 'Furkan Kavlak',
          'email' => 'furkan@kavlak.me',
          'password' => bcrypt('1446845'),
          'phone' => '05436456686',
          'birthday' => '1994-05-24',
          'whatsapp' => 1,
      ]);
      DB::table('departments')->insert([
          'name' => 'Software Engineering',
          'slug' => 'software-engineering'
      ]);
      DB::table('teams')->insert([
          'name' => 'Organisation',
          'slug' => 'organisation'
      ]);
    }
}
