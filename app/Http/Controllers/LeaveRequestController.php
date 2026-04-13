<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Models\LeaveBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
use Carbon\Carbon;

class LeaveRequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        if ($user->isHead()) {
            $leaveRequests = LeaveRequest::with('employee')
                ->latest()
                ->paginate(10);
        } else {
            $leaveRequests = LeaveRequest::where('employee_id', $user->id)
                ->latest()
                ->paginate(10);
        }
        
        return Inertia::render('LeaveRequests/Index', [
            'leaveRequests' => $leaveRequests,
            'isHead' => $user->isHead(),
            'currentUserId' => $user->id,
        ]);
    }

    public function create()
    {
        return Inertia::render('LeaveRequests/Create', [
            'remainingDays' => Auth::user()->remaining_leave_days,
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'leave_type' => 'required|in:annual,sick,personal,unpaid,maternity,paternity',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();
        $daysRequested = Carbon::parse($request->start_date)->diffInDays(Carbon::parse($request->end_date)) + 1;
        
        if ($request->leave_type !== 'unpaid' && $user->remaining_leave_days < $daysRequested) {
            return back()->withErrors(['error' => 'Insufficient leave days.'])->withInput();
        }

        LeaveRequest::create([
            'employee_id' => $user->id,
            'leave_type' => $request->leave_type,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);
        
        return redirect()->route('leave-requests.index')
            ->with('success', 'Leave request submitted!');
    }

    public function edit(LeaveRequest $leaveRequest)
    {
        if (Auth::user()->id !== $leaveRequest->employee_id && !Auth::user()->isHead()) {
            abort(403);
        }
        
        if ($leaveRequest->status !== 'pending') {
            return redirect()->route('leave-requests.index')
                ->with('error', 'Cannot edit processed request.');
        }
        
        return Inertia::render('LeaveRequests/Edit', [
            'leaveRequest' => $leaveRequest,
        ]);
    }

    public function show(LeaveRequest $leaveRequest)
    {
        if (Auth::user()->id !== $leaveRequest->employee_id && !Auth::user()->isHead()) {
            abort(403);
        }

        $leaveRequest->load('employee', 'approver');

        return Inertia::render('LeaveRequests/Show', [
            'leaveRequest' => $leaveRequest,
            'isHead' => Auth::user()->isHead(),
        ]);
    }

    public function update(Request $request, LeaveRequest $leaveRequest)
    {
        if (Auth::user()->id !== $leaveRequest->employee_id) {
            abort(403);
        }
        
        if ($leaveRequest->status !== 'pending') {
            return back()->with('error', 'Cannot edit processed request.');
        }

        $validator = Validator::make($request->all(), [
            'leave_type' => 'required|in:annual,sick,personal,unpaid,maternity,paternity',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|min:10',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $leaveRequest->update($request->all());
        
        return redirect()->route('leave-requests.index')
            ->with('success', 'Leave request updated!');
    }

    public function updateStatus(Request $request, LeaveRequest $leaveRequest)
    {
        if (!Auth::user()->isHead()) {
            abort(403);
        }

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:approved,rejected',
            'head_comment' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $leaveRequest->update([
            'status' => $request->status,
            'head_comment' => $request->head_comment,
            'approved_by' => Auth::id(),
            'approved_at' => now(),
        ]);

        if ($request->status === 'approved' && $leaveRequest->leave_type !== 'unpaid') {
            $employee = Employee::find($leaveRequest->employee_id);
            $daysUsed = $leaveRequest->days_requested;
            $employee->decrement('remaining_leave_days', $daysUsed);
            
            // Update leave balance
            $balance = LeaveBalance::where('employee_id', $employee->id)
                ->where('year', date('Y'))
                ->first();
                
            if ($balance) {
                $field = 'used_' . $leaveRequest->leave_type;
                if (property_exists($balance, $field)) {
                    $balance->increment($field, $daysUsed);
                }
            }
        }

        return back()->with('success', "Request {$request->status}!");
    }

    public function destroy(LeaveRequest $leaveRequest)
    {
        if (Auth::user()->id !== $leaveRequest->employee_id && !Auth::user()->isHead()) {
            abort(403);
        }
        
        if ($leaveRequest->status !== 'pending') {
            return back()->with('error', 'Cannot delete processed request.');
        }
        
        $leaveRequest->delete();
        
        return redirect()->route('leave-requests.index')
            ->with('success', 'Leave request deleted!');
    }
}
