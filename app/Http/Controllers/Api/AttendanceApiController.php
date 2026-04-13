<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AttendanceApiController extends Controller
{
    public function todayStatus()
    {
        $user = Auth::user();
        $attendance = Attendance::where('employee_id', $user->id)
            ->where('date', today())
            ->first();
            
        return response()->json([
            'success' => true,
            'data' => [
                'checked_in' => $attendance && $attendance->check_in_time,
                'checked_out' => $attendance && $attendance->check_out_time,
                'check_in_time' => $attendance?->check_in_time,
                'check_out_time' => $attendance?->check_out_time,
                'status' => $attendance?->status,
            ]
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
            return response()->json(['success' => false, 'message' => 'Already checked in'], 400);
        }
        
        $checkInTime = Carbon::now();
        $status = $checkInTime->format('H:i') > '09:00' ? 'late' : 'present';
        
        $attendance = Attendance::updateOrCreate(
            ['employee_id' => $user->id, 'date' => $today],
            [
                'check_in_time' => $checkInTime,
                'status' => $status,
                'check_in_ip' => $request->ip()
            ]
        );
        
        return response()->json(['success' => true, 'message' => 'Checked in', 'data' => $attendance]);
    }
    
    public function checkOut(Request $request)
    {
        $user = Auth::user();
        $today = today();
        
        $attendance = Attendance::where('employee_id', $user->id)
            ->where('date', $today)
            ->first();
            
        if (!$attendance || !$attendance->check_in_time) {
            return response()->json(['success' => false, 'message' => 'Check in first'], 400);
        }
        
        if ($attendance->check_out_time) {
            return response()->json(['success' => false, 'message' => 'Already checked out'], 400);
        }
        
        $attendance->update([
            'check_out_time' => Carbon::now(),
            'check_out_ip' => $request->ip()
        ]);
        
        return response()->json(['success' => true, 'message' => 'Checked out', 'data' => $attendance]);
    }
    
    public function getStatistics()
    {
        if (Auth::check()) {
            $user = Auth::user();

            $totalPresent = $user->attendances()->whereIn('status', ['present', 'half_day'])->count();
            $totalLate = $user->attendances()->where('status', 'late')->count();
            $totalAbsent = $user->attendances()->where('status', 'absent')->count();
            $thisMonthPresent = $user->attendances()
                ->whereMonth('date', date('m'))
                ->whereIn('status', ['present', 'half_day'])
                ->count();
        } else {
            $totalPresent = Attendance::whereIn('status', ['present', 'half_day'])->count();
            $totalLate = Attendance::where('status', 'late')->count();
            $totalAbsent = Attendance::where('status', 'absent')->count();
            $thisMonthPresent = Attendance::whereMonth('date', date('m'))
                ->whereIn('status', ['present', 'half_day'])
                ->count();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'total_present' => $totalPresent,
                'total_late' => $totalLate,
                'total_absent' => $totalAbsent,
                'this_month_present' => $thisMonthPresent,
                'total_employees' => Employee::count(),
                'attendance_rate' => $totalPresent + $totalLate > 0 
                    ? round(($totalPresent / ($totalPresent + $totalLate + $totalAbsent)) * 100, 2)
                    : 0
            ]
        ]);
    }
}
