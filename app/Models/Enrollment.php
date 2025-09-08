<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jlpt_class_id',
        'ssw_class_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function jlptClass()
    {
        return $this->belongsTo(JlptClass::class);
    }

    public function sswClass()
    {
        return $this->belongsTo(SswClass::class);
    }
}


