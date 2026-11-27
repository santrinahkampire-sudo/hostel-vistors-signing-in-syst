<?php

namespace Database\Seeders;

use App\Models\Resident;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Seeder;

// Adds sample data so the system is not empty the first time you open it.
// Every account below uses the password: password
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Moses Kato', 'email' => 'guard@hostel.ug', 'password' => 'password', 'role' => 'guard']);
        User::create(['name' => 'Rita Achieng', 'email' => 'manager@hostel.ug', 'password' => 'password', 'role' => 'manager']);
        User::create(['name' => 'System Admin', 'email' => 'admin@hostel.ug', 'password' => 'password', 'role' => 'admin']);

        $grace = Resident::create(['name' => 'Grace Namuli', 'room' => 'A-12', 'phone' => '0772 100 201']);
        $brian = Resident::create(['name' => 'Brian Okello', 'room' => 'B-04', 'phone' => '0701 220 330']);
        $aisha = Resident::create(['name' => 'Aisha Nakato', 'room' => 'A-21', 'phone' => '0759 400 118']);
        $peter = Resident::create(['name' => 'Peter Mugisha', 'room' => 'C-09', 'phone' => '0782 555 906']);

        // two visitors still inside, three who have already left
        Visit::create(['name' => 'Sarah Auma', 'phone' => '0772 981 004', 'resident_id' => $grace->id, 'purpose' => 'Family', 'time_in' => now()->subMinutes(150), 'time_out' => null]);
        Visit::create(['name' => 'David Ssemwogerere', 'phone' => '0701 334 872', 'resident_id' => $brian->id, 'purpose' => 'Study group', 'time_in' => now()->subMinutes(40), 'time_out' => null]);
        Visit::create(['name' => 'Jumia Delivery', 'phone' => '0750 000 111', 'resident_id' => $aisha->id, 'purpose' => 'Delivery', 'time_in' => now()->subMinutes(300), 'time_out' => now()->subMinutes(290)]);
        Visit::create(['name' => 'Joan Nabirye', 'phone' => '0783 210 765', 'resident_id' => $peter->id, 'purpose' => 'Friend', 'time_in' => now()->subMinutes(220), 'time_out' => now()->subMinutes(130)]);
        Visit::create(['name' => 'Ivan Kiggundu', 'phone' => '0705 667 120', 'resident_id' => $grace->id, 'purpose' => 'Friend', 'time_in' => now()->subMinutes(500), 'time_out' => now()->subMinutes(420)]);
    }
}
