<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isHead()) {
            $totalEmployees = Employee::count();
            $pendingLeaves = LeaveRequest::where('status', 'pending')->count();
            $approvedLeaves = LeaveRequest::where('status', 'approved')->count();
            $todayAttendance = Attendance::where('date', today())->count();
            
            $recentLeaveRequests = LeaveRequest::with('employee')
                ->latest()
                ->take(5)
                ->get();
                
            $recentAttendances = Attendance::with('employee')
                ->where('date', today())
                ->latest()
                ->take(5)
                ->get();
                
            $leaveTrends = [
                'Jan' => LeaveRequest::whereMonth('created_at', 1)->count(),
                'Feb' => LeaveRequest::whereMonth('created_at', 2)->count(),
                'Mar' => LeaveRequest::whereMonth('created_at', 3)->count(),
                'Apr' => LeaveRequest::whereMonth('created_at', 4)->count(),
                'May' => LeaveRequest::whereMonth('created_at', 5)->count(),
                'Jun' => LeaveRequest::whereMonth('created_at', 6)->count(),
            ];
            
            return Inertia::render('Dashboard/HeadDashboard', [
                'stats' => [
                    'totalEmployees' => $totalEmployees,
                    'pendingLeaves' => $pendingLeaves,
                    'approvedLeaves' => $approvedLeaves,
                    'todayAttendance' => $todayAttendance,
                ],
                'recentLeaveRequests' => $recentLeaveRequests,
                'recentAttendances' => $recentAttendances,
                'leaveTrends' => $leaveTrends,
            ]);
        } else {
            $leaveRequests = LeaveRequest::where('employee_id', $user->id)
                ->latest()
                ->take(5)
                ->get();
                
            $todayAttendance = Attendance::where('employee_id', $user->id)
                ->where('date', today())
                ->first();
                
            $pendingLeaveCount = LeaveRequest::where('employee_id', $user->id)
                ->where('status', 'pending')
                ->count();
                
            $thisMonthAttendance = Attendance::where('employee_id', $user->id)
                ->whereMonth('date', date('m'))
                ->count();
                
            return Inertia::render('Dashboard/EmployeeDashboard', [
                'leaveRequests' => $leaveRequests,
                'todayAttendance' => $todayAttendance,
                'pendingLeaveCount' => $pendingLeaveCount,
                'remainingLeaveDays' => $user->remaining_leave_days,
                'thisMonthAttendance' => $thisMonthAttendance,
            ]);
        }
    }
}