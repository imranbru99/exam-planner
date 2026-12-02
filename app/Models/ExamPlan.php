<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamPlan extends Model
{
    protected $table = 'exam_plans';

    protected $fillable = ['exam', 'on_date', 'topics_left', 'calm'];

    protected $casts = ['on_date' => 'date', 'calm' => 'boolean'];
}
