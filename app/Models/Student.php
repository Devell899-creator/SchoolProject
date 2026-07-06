<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    //   use SoftDeletes;

      protected $fillable = [
        'name',
        'roll_no',
        'email',
        'phone',
        'classroom_id'
    ];

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}
