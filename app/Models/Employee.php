<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory, SoftDeletes;

    public $timestamps = true;
    protected $table = 'employees';
    protected $dates = ['deleted_at'];

    protected $fillable = [
        'emp_name',
        'emp_email',
        'emp_phone',
        'emp_address',
        'emp_designation',
        'emp_joining_date',
        'emp_status'
    ];

    public function scopeAcgtive($query)
    {
        return $query->where('emp_status', 'active');
    }
}
