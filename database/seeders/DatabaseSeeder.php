<?php

namespace Database\Seeders;

use App\Models\CashPeriod;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\TrainingSession;
use App\Models\User;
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
        // Jalankan UserSeeder terlebih dahulu
        $this->call([
            UserSeeder::class,
        ]);

        // Ambil akun yang sudah dibuat di UserSeeder
        $player1 = User::where('username', 'player1')->first();
        $player2 = User::where('username', 'player2')->first();
        $player3 = User::where('username', 'player3')->first();

        // Buat Data Kelas
        $kelas1 = SchoolClass::firstOrCreate(['name' => 'PPLG X-1']);
        $kelas2 = SchoolClass::firstOrCreate(['name' => 'TJKT XI-2']);
        $kelas3 = SchoolClass::firstOrCreate(['name' => 'DKV XII-3']);

        // Buat / Perbarui Data Siswa beserta relasi user_id
        Student::updateOrCreate(
            ['nis' => '12500001'],
            [
                'name' => 'Raka Aditya',
                'class_id' => $kelas1->id,
                'user_id' => $player1?->id,
            ]
        );

        Student::updateOrCreate(
            ['nis' => '12500002'],
            [
                'name' => 'Muhammad Fadlan',
                'class_id' => $kelas2->id,
                'user_id' => $player2?->id,
            ]
        );

        Student::updateOrCreate(
            ['nis' => '12500003'],
            [
                'name' => 'Dimas Nugraha',
                'class_id' => $kelas3->id,
                'user_id' => $player3?->id,
            ]
        );

        // Buat Data Sesi Latihan
        TrainingSession::firstOrCreate(
            [
                'session_name' => 'Sesi Sabtu',
                'session_date' => now()->toDateString(),
            ],
            [
                'time' => '07:00:00',
                'location' => 'Lapangan Randu, Rancamaya',
            ]
        );

        // Buat Periode Kas
        CashPeriod::firstOrCreate(
            ['period_name' => 'Desember 2026'],
            [
                'month' => 12,
                'year' => 2026,
                'mandatory_amount' => 5000,
            ]
        );
    }
}
