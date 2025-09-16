<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'id',
        'name',
        'gender',
        'dob',
        'age',
        'email',
        'department_id',
    ];

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
