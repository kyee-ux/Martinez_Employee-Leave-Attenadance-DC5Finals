<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Employee extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'employees';
    
    protected $fillable = [
        'employee_id', 'name', 'email', 'password', 'position', 'department',
        'phone', 'address', 'hire_date', 'salary', 'remaining_leave_days',
        'role', 'employment_status'
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'hire_date' => 'date',
        'remaining_leave_days' => 'integer',
        'salary' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($employee) {
            if (!$employee->employee_id) {
                $maxId = static::max('id') + 1;
                $employee->employee_id = 'EMP' . str_pad($maxId, 6, '0', STR_PAD_LEFT);
            }
        });
    }

    public function leaveRequests()
    {
        return $this->hasMany(LeaveRequest::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function leaveBalances()
    {
        return $this->hasMany(LeaveBalance::class);
    }

    public function approvedLeaves()
    {
        return $this->hasMany(LeaveRequest::class, 'approved_by');
    }

    public function isHead()
    {
        return in_array($this->role, ['head', 'admin']);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function scopeActive($query)
    {
        return $query->where('employment_status', 'active');
    }

    public function getCurrentLeaveBalance()
    {
        $currentYear = date('Y');
        $balance = $this->leaveBalances()->where('year', $currentYear)->first();
        
        if (!$balance) {
            $balance = LeaveBalance::create([
                'employee_id' => $this->id,
                'year' => $currentYear,
            ]);
        }
        
        return $balance;
    }
}