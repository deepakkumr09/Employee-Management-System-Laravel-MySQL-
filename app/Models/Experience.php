<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = ['employee_id', 'experience'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}