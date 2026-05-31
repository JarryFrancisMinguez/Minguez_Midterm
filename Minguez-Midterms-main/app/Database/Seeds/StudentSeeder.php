<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');
        
        // Find the 'student' role ID
        $roleRow = $this->db->table('roles')->where('name', 'student')->get()->getRowArray();
        $studentRoleId = $roleRow ? (int) $roleRow['id'] : null;
        
        $hash = password_hash('Password1', PASSWORD_DEFAULT);

        $students = [
            [
                'name'   => 'John Doe',
                'email'  => 'john@example.com',
                'course' => 'Computer Science',
            ],
            [
                'name'   => 'Jane Smith',
                'email'  => 'jane@example.com',
                'course' => 'Information Technology',
            ],
            [
                'name'   => 'Alex Rivera',
                'email'  => 'alex@example.com',
                'course' => 'Data Science',
            ],
        ];

        foreach ($students as $studentData) {
            // Check if user already exists to avoid unique email constraint errors
            $existing = $this->db->table('users')->where('email', $studentData['email'])->get()->getRowArray();
            
            if (!$existing) {
                // First create the user
                $this->db->table('users')->insert([
                    'name'       => $studentData['name'],
                    'username'   => strtolower(str_replace(' ', '', $studentData['name'])), // Adding username to prevent constraint errors
                    'email'      => $studentData['email'],
                    'password'   => $hash,
                    'role_id'    => $studentRoleId,
                    'role'       => 0, // Fallback for your original Users table structure
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                
                $userId = $this->db->insertID();
                
                // Then create the associated student details
                $this->db->table('students')->insert([
                    'student_id' => $userId,
                    'course'     => $studentData['course'],
                ]);
            }
        }
    }
}
