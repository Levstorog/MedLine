<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use App\Models\Payment;
use App\Models\Specialization;
use App\Models\Status;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        foreach (Status::TITLES as $title) {
            Status::firstOrCreate(['title' => $title]);
        }
    
        User::firstOrNew(['login' => 'administrator'])->forceFill([
            'lastname' => 'Администратор',
            'firstname' => 'MedLine',
            'middlename' => 'MedLine',
            'tel' => '+70000000000',
            'email' => 'admin@medline.local',
            'password' => 'administrator',
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();
        

        Doctor::create([
            'name' => 'Смирнова Анна Сергеевна', 
            'specialization' => 'Терапевт'
        ]);
        Doctor::create([
            'name' => 'Кузнецов Дмитрий Олегович',
            'specialization' => 'Стоматолог'
        ]);
        Doctor::create([
            'name' => 'Попова Елена Викторовна',
            'specialization' => 'Дерматолог'
        ]);
        Doctor::create([
            'name' => 'Соколов Михаил Андреевич',
            'specialization' => 'Невролог'
        ]);
    }
}
