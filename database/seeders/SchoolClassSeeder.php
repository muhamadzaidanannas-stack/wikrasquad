<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class SchoolClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $majors = ['PPLG', 'TJKT', 'DKV', 'PMN', 'MPLB', 'KLN', 'HTL'];
        $grades = ['X', 'XI', 'XII'];

        foreach ($majors as $major) {
            foreach ($grades as $grade) {
                // Membuat rombel 1 sampai 2 untuk tiap jurusan & tingkat (contoh: PPLG X-1, PPLG X-2)
                for ($rombel = 1; $rombel <= 2; $rombel++) {
                    SchoolClass::firstOrCreate([
                        'name' => "{$major} {$grade}-{$rombel}",
                    ]);
                }
            }
        }
    }
}
