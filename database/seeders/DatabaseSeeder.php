<?php

namespace Database\Seeders;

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
        // Master Data
        $sd = \App\Models\SchoolLevel::create(['name' => 'SD']);
        $smp = \App\Models\SchoolLevel::create(['name' => 'SMP']);
        $sma = \App\Models\SchoolLevel::create(['name' => 'SMA']);
        $smk = \App\Models\SchoolLevel::create(['name' => 'SMK']);
        $kuliah = \App\Models\SchoolLevel::create(['name' => 'KULIAH']);

        $loc1 = \App\Models\Location::create(['province' => 'DKI Jakarta', 'city' => 'Jakarta Selatan', 'district' => 'Tebet', 'postal_code' => '12810']);
        $loc2 = \App\Models\Location::create(['province' => 'Jawa Barat', 'city' => 'Bandung', 'district' => 'Coblong', 'postal_code' => '40132']);

        $accA = \App\Models\Accreditation::create(['grade' => 'A', 'description' => 'Unggul']);
        $accB = \App\Models\Accreditation::create(['grade' => 'B', 'description' => 'Baik']);

        $fac1 = \App\Models\Facility::create(['name' => 'Laboratorium Komputer']);
        $fac2 = \App\Models\Facility::create(['name' => 'Perpustakaan Digital']);
        $fac3 = \App\Models\Facility::create(['name' => 'Lapangan Olahraga']);

        $maj1 = \App\Models\Major::create(['name' => 'IPA', 'level_applicable' => 'SMA']);
        $maj2 = \App\Models\Major::create(['name' => 'IPS', 'level_applicable' => 'SMA']);
        $maj3 = \App\Models\Major::create(['name' => 'Teknik Komputer Jaringan', 'level_applicable' => 'SMK']);

        // Schools
        $school1 = \App\Models\School::create([
            'name' => 'SMA Negri 8 Jakarta',
            'level_id' => $sma->id,
            'accreditation_id' => $accA->id,
            'location_id' => $loc1->id,
            'address' => 'Jl. Taman Bukit Duri No.2',
            'description' => 'Sekolah unggulan di Jakarta',
            'tuition_fee_min' => 0,
            'tuition_fee_max' => 1000000,
            'rating' => 4.8,
            'latitude' => -6.22,
            'longitude' => 106.85,
            'website' => 'http://sman8jkt.sch.id',
            'is_active' => true,
        ]);
        $school1->facilities()->attach([$fac1->id, $fac2->id, $fac3->id]);
        $school1->majors()->attach([$maj1->id, $maj2->id]);

        $school2 = \App\Models\School::create([
            'name' => 'SMK Telkom Bandung',
            'level_id' => $smk->id,
            'accreditation_id' => $accA->id,
            'location_id' => $loc2->id,
            'address' => 'Jl. Radio Palasari',
            'description' => 'SMK berbasis teknologi informasi',
            'tuition_fee_min' => 5000000,
            'tuition_fee_max' => 15000000,
            'rating' => 4.7,
            'latitude' => -6.97,
            'longitude' => 107.63,
            'website' => 'http://smktelkom-bdg.sch.id',
            'is_active' => true,
        ]);
        $school2->facilities()->attach([$fac1->id, $fac3->id]);
        $school2->majors()->attach([$maj3->id]);
    }
}