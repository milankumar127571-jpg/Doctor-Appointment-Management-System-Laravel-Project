<?php

namespace Database\Seeders;

use App\Models\Appointment;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class AppointmentSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'patient_name' => 'Rahul Sharma',
                'contact_number' => '9876500001',
                'doctor_name' => 'Dr. Amit Patel',
                'appointment_date' => Carbon::today()->addDays(1)->toDateString(),
                'appointment_time' => '10:00',
                'reason' => 'General consultation',
                'status' => 'Confirmed',
            ],
            [
                'patient_name' => 'Priya Verma',
                'contact_number' => '9876500002',
                'doctor_name' => 'Dr. Neha Shah',
                'appointment_date' => Carbon::today()->addDays(2)->toDateString(),
                'appointment_time' => '11:30',
                'reason' => 'Routine check-up',
                'status' => 'Pending',
            ],
            [
                'patient_name' => 'Aman Gupta',
                'contact_number' => '9876500003',
                'doctor_name' => 'Dr. Amit Patel',
                'appointment_date' => Carbon::today()->addDays(3)->toDateString(),
                'appointment_time' => '14:00',
                'reason' => 'General consultation',
                'status' => 'Confirmed',
            ],
            [
                'patient_name' => 'Amarjeet Gupta',
                'contact_number' => '9845712643',
                'doctor_name' => 'Dr. Amit Patel',
                'appointment_date' => Carbon::today()->addDays(3)->toDateString(),
                'appointment_time' => '14:00',
                'reason' => 'General consultation',
                'status' => 'Pending',
            ],
            [
                'patient_name' => 'Bittu kumar',
                'contact_number' => '6200712643',
                'doctor_name' => 'Dr. Santosh Kumar',
                'appointment_date' => Carbon::today()->addDays(3)->toDateString(),
                'appointment_time' => '14:00',
                'reason' => 'General consultation',
                'status' => 'Confirmed',
            ],
        ];

        foreach ($samples as $sample) {
            Appointment::create($sample);
        }
    }
}
