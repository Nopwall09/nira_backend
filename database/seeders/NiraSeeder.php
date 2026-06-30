<?php

namespace Database\Seeders;

use App\Models\Driver;
use App\Models\Fleet;
use App\Models\PassengerLog;
use App\Models\Route;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class NiraSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin User
        User::create([
        'name' => 'Admin Nira',
        'username' => 'admin',
        'password' => Hash::make('password'),
        'role' => 'admin',
        ]);
        
        
        // 2. Create Fleets
        // $fleetCeria1 = Fleet::create(['plate_number' => 'AG 1234 ABC', 'fleet_name' => 'Ceria 1', 'type' => 'Ceria']);
        // $fleetCeria2 = Fleet::create(['plate_number' => 'AG 5678 DEF', 'fleet_name' => 'Ceria 2', 'type' => 'Ceria']);
        $fleetSatria1 = Fleet::create(['plate_number' => 'AG 9876 GHI', 'fleet_name' => 'Satria 1', 'type' => 'Satria']);
        
        // 3. Create Drivers
        $driverUser1 = User::create(['name' => 'Bambang Supriyadi', 'username' => 'bambang', 'password' => Hash::make('password'), 'role' => 'driver']);
        $driver1 = Driver::create(['user_id' => $driverUser1->id]);
        
        // $driverUser2 = User::create(['name' => 'Agus Setiawan', 'username' => 'agus', 'password' => Hash::make('password'), 'role' => 'driver']);
        // $driver2 = Driver::create(['user_id' => $driverUser2->id]);
        
        // 4. Create Students and their pickup locations in Kediri
        // $studentsData = [
        // ['name' => 'Ananda Putri', 'username' => 'ananda', 'nis' => '12345', 'address' => 'Jl. Dhoho, Kediri', 'lat' => -7.8214, 'long' => 112.0162],
        // ['name' => 'Budi Santoso', 'username' => 'budi', 'nis' => '12346', 'address' => 'Perumahan Mojoroto Indah, Kediri', 'lat' => -7.8115, 'long' => 111.9976],
        // ['name' => 'Citra Lestari', 'username' => 'citra', 'nis' => '12347', 'address' => 'Jl. Patimura, Ngasem, Kediri', 'lat' => -7.8045, 'long' => 112.0301],
        // ['name' => 'Dewi Anggraini', 'username' => 'dewi', 'nis' => '12348', 'address' => 'Gampengrejo, Kediri', 'lat' => -7.7689, 'long' => 112.0184],
        // ];
        
        // foreach ($studentsData as $data) {
        //     $user = User::create([
        //     'name' => $data['name'],
        //     'username' => $data['username'],
        //     'password' => Hash::make('password'),
        //     'role' => 'student',
        //     ]);
            
        //     Student::create([
        //     'user_id' => $user->id,
        //     'nis' => $data['nis'],
        //     'pickup_address' => $data['address'],
        //     'pickup_lat' => $data['lat'],
        //     'pickup_long' => $data['long'], // Diperbaiki dari lon ke long
        //     ]);
        // }
        
        // // 5. Plotting Routes (Admin's job)
        // $allStudents = Student::all();
        // Route::create(['driver_id' => $driver1->id, 'fleet_id' => $fleetCeria1->id, 'student_id' => $allStudents[0]->id]);
        // Route::create(['driver_id' => $driver1->id, 'fleet_id' => $fleetCeria1->id, 'student_id' => $allStudents[1]->id]);
        // Route::create(['driver_id' => $driver2->id, 'fleet_id' => $fleetCeria2->id, 'student_id' => $allStudents[2]->id]);
        // Route::create(['driver_id' => $driver2->id, 'fleet_id' => $fleetCeria2->id, 'student_id' => $allStudents[3]->id]);
        
        // // 6. Create some passenger logs for Satria bus (rekap baru)
        // // Pastikan ada minimal satu sekolah
        // $school = \App\Models\School::first() ?? \App\Models\School::create(['name' => 'SMP 2 Kediri']);
        // \App\Models\PassengerLog::create([
        // 'driver_id' => $driver1->id,
        // 'fleet_id' => $fleetSatria1->id,
        // 'date' => now()->toDateString(),
        // 'count' => 15,
        // 'type' => 'general',
        // 'school_id' => null,
        // 'last_synced_at' => now(),
        // ]);
        // \App\Models\PassengerLog::create([
        // 'driver_id' => $driver1->id,
        // 'fleet_id' => $fleetSatria1->id,
        // 'date' => now()->toDateString(),
        // 'count' => 7,
        // 'type' => 'student',
        // 'school_id' => $school->id,
        // 'last_synced_at' => now(),
        // ]);
    }
    
    
}
