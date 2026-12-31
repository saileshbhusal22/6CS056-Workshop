<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $adminAccount = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('Admin@123'),
                'role' => 'admin',
            ]
        );

        $saileshStaff = User::updateOrCreate(
            ['email' => 'sailesh.staff@institute.edu.np'],
            [
                'name' => 'Sailesh Staff',
                'password' => Hash::make('SecurePass@123'),
                'role' => 'user',
            ]
        );

        $roshanStaff = User::updateOrCreate(
            ['email' => 'roshan.staff@institute.edu.np'],
            [
                'name' => 'Roshan Staff',
                'password' => Hash::make('RoshanPass@123'),
                'role' => 'user',
            ]
        );

        $courseCatalog = [
            [
                'user_id' => $saileshStaff->id,
                'name' => 'Laravel Full-Stack Engineering',
                'description' => 'MVC architecture, Eloquent ORM, REST APIs, and security.',
                'duration' => 12,
                'fee' => 24500.00,
                'difficulty' => 'Medium',
                'is_active' => true,
            ],
            [
                'user_id' => $saileshStaff->id,
                'name' => 'Modern JavaScript & Async UI',
                'description' => 'Fetch API, debouncing, AbortController, and reactive interfaces.',
                'duration' => 8,
                'fee' => 16500.00,
                'difficulty' => 'Easy',
                'is_active' => true,
            ],
            [
                'user_id' => $roshanStaff->id,
                'name' => 'Cloud Architecture & Docker',
                'description' => 'Container orchestration, reverse proxies, and Linux deployments.',
                'duration' => 10,
                'fee' => 28000.00,
                'difficulty' => 'Hard',
                'is_active' => true,
            ],
            [
                'user_id' => $adminAccount->id,
                'name' => 'Database Optimization & SQL',
                'description' => 'Relational schema design, indexing strategies, and query tuning.',
                'duration' => 6,
                'fee' => 14000.00,
                'difficulty' => 'Medium',
                'is_active' => true,
            ],
        ];

        foreach ($courseCatalog as $courseEntry) {
            Course::updateOrCreate(
                ['name' => $courseEntry['name']],
                $courseEntry
            );
        }

        $studentNames = [
            'Sailesh Bhusal',
            'Pratiksha Gurung',
            'Binod Thapa',
            'Nisha Adhikari',
            'Kshitiz Pandey',
            'Anisha Shrestha',
            'Dipesh Karki',
            'Srijana Maharjan',
            'Bikash Tamang',
            'Manisha Pokhrel',
            'Saurav Regmi',
            'Aayusha Neupane',
            'Prabin Basnet',
            'Swastika Bhandari',
            'Nabin Subedi',
            'Ritu Gautam',
            'Aashish Khadka',
            'Smriti Rijal',
            'Suman Acharya',
            'Kabita Lamichhane',
            'Utsav Dahal',
            'Pooja Tiwari',
            'Ramesh Magar',
            'Diksha Ghimire',
            'Niraj Bhattarai',
        ];

        $cities = ['Kathmandu', 'Lalitpur', 'Pokhara', 'Chitwan', 'Butwal', 'Biratnagar'];

        foreach ($studentNames as $idx => $fullName) {
            $slug = strtolower(str_replace(' ', '.', $fullName));
            $num = str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);

            Student::updateOrCreate(
                ['email' => "{$slug}@institute.edu.np"],
                [
                    'name' => $fullName,
                    'phone' => "9841002{$num}0",
                    'address' => $cities[$idx % count($cities)] . ', Nepal',
                    'date_of_birth' => sprintf('200%d-%02d-%02d', ($idx % 4) + 1, ($idx % 12) + 1, ($idx % 25) + 1),
                ]
            );
        }
    }
}
