<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id', 'year', 'annual_leave', 'sick_leave', 'personal_leave',
        'used_annual', 'used_sick', 'used_personal'
    ];

    protected $casts = [
        'annual_leave' => 'decimal:1',
        'sick_leave' => 'decimal:1',
        'personal_leave' => 'decimal:1',
        'used_annual' => 'decimal:1',
        'used_sick' => 'decimal:1',
        'used_personal' => 'decimal:1',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function getRemainingAnnualAttribute()
    {
        return $this->annual_leave - $this->used_annual;
    }

    public function getRemainingSickAttribute()
    {
        return $this->sick_leave - $this->used_sick;
    }

    public function getRemainingPersonalAttribute()
    {
        return $this->personal_leave - $this->used_personal;
    }
}   