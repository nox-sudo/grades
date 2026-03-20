<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    protected $fillable = ['name', 'teacher'];

    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    public function averageGrade()
    {
        return $this->grades()->avg('grade');
    }
}
