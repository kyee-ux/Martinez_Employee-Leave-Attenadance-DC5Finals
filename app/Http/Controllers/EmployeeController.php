<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::withCount(['leaveRequests', 'attendances'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
return Inertia::render('Employee/Index', [
            'employees' => $employees,
        ]);
    }

    public function create()
    {
return Inertia::render('Employee/Create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees',
            'password' => 'required|min:6',
            'position' => 'required|string',
            'department' => 'required|string',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'hire_date' => 'required|date',
            'salary' => 'nullable|numeric',
            'role' => 'required|in:employee,head,admin',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $employee = Employee::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'position' => $request->position,
            'department' => $request->department,
            'phone' => $request->phone,
            'address' => $request->address,
            'hire_date' => $request->hire_date,
            'salary' => $request->salary,
            'role' => $request->role,
        ]);

        LeaveBalance::create([
            'employee_id' => $employee->id,
            'year' => date('Y'),
        ]);

        return redirect()->route('employees.index')
            ->with('success', 'Employee created!');
    }

    public function show(Employee $employee)
    {
        $employee->load([
            'leaveRequests' => fn($q) => $q->latest()->limit(10),
            'attendances' => fn($q) => $q->latest()->limit(10),
            'leaveBalances'
        ]);
        
        $statistics = [
            'total_leaves' => $employee->leaveRequests()->count(),
            'approved_leaves' => $employee->leaveRequests()->where('status', 'approved')->count(),
            'pending_leaves' => $employee->leaveRequests()->where('status', 'pending')->count(),
            'attendance_rate' => $this->calculateAttendanceRate($employee),
        ];
        
return Inertia::render('Employee/Show', [
            'employee' => $employee,
            'statistics' => $statistics,
        ]);
    }

    public function edit(Employee $employee)
    {
return Inertia::render('Employee/Edit', [
            'employee' => $employee,
        ]);
    }

    public function update(Request $request, Employee $employee)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'position' => 'required|string',
            'department' => 'required|string',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'salary' => 'nullable|numeric',
            'role' => 'required|in:employee,head,admin',
            'employment_status' => 'required|in:active,on_leave,terminated',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $employee->update($request->except('password'));
        
        if ($request->filled('password')) {
            $employee->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('employees.index')
            ->with('success', 'Employee updated!');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->leaveRequests()->exists() || $employee->attendances()->exists()) {
            return back()->with('error', 'Cannot delete employee with records.');
        }
        
        $employee->delete();
        
        return redirect()->route('employees.index')
            ->with('success', 'Employee deleted!');
    }
    
    private function calculateAttendanceRate($employee)
    {
        $totalDays = $employee->attendances()->count();
        if ($totalDays === 0) return 0;
        
        $presentDays = $employee->attendances()
            ->whereIn('status', ['present', 'half_day'])
            ->count();
            
        return round(($presentDays / $totalDays) * 100, 2);
    }
}