<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentTimetable extends Model
{
    protected $fillable = [
        'user_id',
        'subject_id',
        'day_id',
        'hall_id',
        'lecturer_group_id',
        'time_from',
        'time_to',
    ];

    public function student()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_id');
    }

    public function day()
    {
        return $this->belongsTo(Day::class, 'day_id');
    }

    public function hall()
    {
        return $this->belongsTo(Hall::class, 'hall_id');
    }

    public function lecturerGroup()
    {
        return $this->belongsTo(LecturerGroup::class, 'lecturer_group_id');
    }
}