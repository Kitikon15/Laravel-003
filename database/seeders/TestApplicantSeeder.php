<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Applicant;

class TestApplicantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Applicant::create([
            'id_number' => 'ID001',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '0932126503',
            'birth_date' => '1990-01-01',
        ]);
    }
}