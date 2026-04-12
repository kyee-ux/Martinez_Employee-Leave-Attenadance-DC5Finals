<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Attendance;
use App\Models\LeaveBalance;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create Head
        $head = Employee::create([
            'employee_id' => 'HEAD001',
            'name' => 'John Manager',
            'email' => 'head@example.com',
            'password' => Hash::make('password'),
            'position' => 'Department Head',
            'department' => 'Management',
            'phone' => '1234567890',
            'hire_date' => '2020-01-01',
            'salary' => 75000,
            'remaining_leave_days' => 15,
            'role' => 'head',
            'employment_status' => 'active',
        ]);
        
        // Create Admin
        Employee::create([
            'employee_id' => 'ADMIN001',
            'name' => 'Sarah Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'position' => 'System Administrator',
            'department' => 'IT',
            'phone' => '1234567891',
            'hire_date' => '2019-06-01',
            'salary' => 80000,
            'remaining_leave_days' => 15,
            'role' => 'admin',
            'employment_status' => 'active',
        ]);
        
        // Create Regular Employee
        $employee = Employee::create([
            'employee_id' => 'EMP001',
            'name' => 'John Employee',
            'email' => 'employee@example.com',
            'password' => Hash::make('password'),
            'position' => 'Software Developer',
            'department' => 'IT',
            'phone' => '1234567892',
            'hire_date' => '2022-01-15',
            'salary' => 50000,
            'remaining_leave_days' => 12,
            'role' => 'employee',
            'employment_status' => 'active',
        ]);
        
        // Create leave balance
        LeaveBalance::create([
            'employee_id' => $employee->id,
            'year' => date('Y'),
            'annual_leave' => 12,
            'sick_leave' => 10,
            'personal_leave' => 3,
        ]);
        
        // Create sample leave request
        LeaveRequest::create([
            'employee_id' => $employee->id,
            'leave_type' => 'annual',
            'start_date' => Carbon::now()->addDays(5),
            'end_date' => Carbon::now()->addDays(7),
            'reason' => 'Family vacation',
            'status' => 'pending',
        ]);
        
        // Create sample attendance
        Attendance::create([
            'employee_id' => $employee->id,
            'date' => today(),
            'check_in_time' => Carbon::now()->setTime(8, 30),
            'check_out_time' => Carbon::now()->setTime(17, 0),
            'status' => 'present',
            'hours_worked' => 8,
        ]);
    }
}