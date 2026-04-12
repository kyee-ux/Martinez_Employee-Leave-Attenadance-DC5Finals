<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Carbon\Carbon;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isHead()) {
            $attendances = Attendance::with('employee')
                ->latest()
                ->paginate(15);
            $employees = Employee::all();
        } else {
            $attendances = Attendance::where('employee_id', $user->id)
                ->latest()
                ->paginate(15);
            $employees = [];
        }
        
        $todayAttendance = Attendance::where('employee_id', $user->id)
            ->where('date', today())
            ->first();
        
        return Inertia::render('Attendance/Index', [
            'attendances' => $attendances,
            'employees' => $employees,
            'isHead' => $user->isHead(),
            'todayAttendance' => $todayAttendance,
        ]);
    }

    public function checkIn(Request $request)
    {
        $user = Auth::user();
        $today = today();
        
        $existing = Attendance::where('employee_id', $user->id)
            ->where('date', $today)
            ->first();
            
        if ($existing && $existing->check_in_time) {
            return back()->with('error', 'Already checked in today!');
        }
        
        $checkInTime = Carbon::now();
        $status = $checkInTime->format('H:i') > '09:00' ? 'late' : 'present';
        
        Attendance::updateOrCreate(
            ['employee_id' => $user->id, 'date' => $today],
            [
                'check_in_time' => $checkInTime,
                'status' => $status,
                'check_in_ip' => $request->ip(),
            ]
        );
        
        return back()->with('success', 'Checked in successfully!');
    }

    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $today = today();
        
        $attendance = Attendance::where('employee_id', $user->id)
            ->where('date', $today)
            ->first();
            
        if (!$attendance || !$attendance->check_in_time) {
            return back()->with('error', 'Must check in first!');
        }
        
        if ($attendance->check_out_time) {
            return back()->with('error', 'Already checked out!');
        }
        
        $attendance->update([
            'check_out_time' => Carbon::now(),
            'check_out_ip' => $request->ip(),
        ]);
        
        return back()->with('success', 'Checked out successfully!');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isHead()) {
            abort(403);
        }
        
        $validator = Validator::make($request->all(), [
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in_time' => 'nullable|date_format:H:i',
            'check_out_time' => 'nullable|date_format:H:i|after:check_in_time',
            'status' => 'required|in:present,absent,late,half_day',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }
        
        Attendance::updateOrCreate(
            ['employee_id' => $request->employee_id, 'date' => $request->date],
            $request->only(['check_in_time', 'check_out_time', 'status', 'notes'])
        );
        
        return redirect()->route('attendance.index')
            ->with('success', 'Attendance recorded!');
    }

    public function destroy(Attendance $attendance)
    {
        if (!Auth::user()->isHead()) {
            abort(403);
        }
        
        $attendance->delete();
        
        return back()->with('success', 'Attendance record deleted!');
    }
}