<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    /**
     * Mass assignable fields.
     */
    protected $fillable = [
        'name',
        'email',
        'position',
        'department',
        'salary',
    ];

    /**
     * Cast attributes to native types.
     */
    protected $casts = [
        'salary' => 'decimal:2',
    ];
}
